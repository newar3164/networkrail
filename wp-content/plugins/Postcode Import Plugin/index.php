<?php
/**
 * Plugin Name:       Location Postcode Importer
 * Plugin URI:        https://example.com/
 * Description:       Imports postcodes from a CSV file to an ACF field for terms in the 'location' taxonomy and displays the field in the admin list.
 * Version:           1.2.0
 * Author:            Your Name
 * Author URI:        https://example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       location-postcode-importer
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Adds the importer page to the admin menu.
 */
function lpi_add_admin_menu() {
    add_management_page(
        'Location Postcode Importer',
        'Location Postcode Importer',
        'manage_options',
        'location_postcode_importer',
        'lpi_render_importer_page'
    );
}
add_action('admin_menu', 'lpi_add_admin_menu');

/**
 * Renders the importer page in the WordPress admin.
 */
function lpi_render_importer_page() {
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <p>This tool will import postcodes from a CSV file into an ACF field ('postcode') for terms in the 'location' taxonomy.</p>
        <p>Your CSV file must have the following columns in this exact order: <strong>Location</strong>, <strong>Full Postcode</strong>, <strong>Short Postcode</strong>.</p>
        
        <div style="border: 1px solid #c3c4c7; padding: 20px; margin-top: 20px;">
            <h2>Upload CSV File</h2>
            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('lpi_import_nonce', 'lpi_nonce_field'); ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row">
                            <label for="csv_file">CSV File</label>
                        </th>
                        <td>
                            <input type="file" id="csv_file" name="csv_file" accept=".csv" required>
                        </td>
                    </tr>
                </table>
                <?php submit_button('Import Postcodes'); ?>
            </form>
        </div>
    </div>
    <?php
}

/**
 * Handles the CSV file upload and processes the import.
 */
function lpi_handle_import() {
    if (empty($_POST) || !isset($_POST['submit']) || !isset($_GET['page']) || 'location_postcode_importer' !== $_GET['page']) {
        return;
    }

    if (!isset($_POST['lpi_nonce_field']) || !wp_verify_nonce($_POST['lpi_nonce_field'], 'lpi_import_nonce')) {
        wp_die('Security check failed.');
    }

    if (!current_user_can('manage_options')) {
        wp_die('You do not have sufficient permissions to access this page.');
    }

    if (isset($_FILES['csv_file']) && UPLOAD_ERR_OK === $_FILES['csv_file']['error']) {
        $file = $_FILES['csv_file'];
        $file_type = mime_content_type($file['tmp_name']);

        if ('text/csv' !== $file_type && 'text/plain' !== $file_type) {
             add_action('admin_notices', 'lpi_admin_notice_error_file_type');
             return;
        }

        lpi_process_csv($file['tmp_name']);
    } else {
        add_action('admin_notices', 'lpi_admin_notice_error_upload');
    }
}
add_action('admin_init', 'lpi_handle_import');


/**
 * Processes the CSV file and updates the terms.
 *
 * @param string $file_path The path to the uploaded CSV file.
 */
function lpi_process_csv($file_path) {
    if (!function_exists('update_field')) {
        add_action('admin_notices', 'lpi_admin_notice_error_acf');
        return;
    }

    $updated_count = 0;
    $skipped_rows = [];
    $row_number = 0;

    if (($handle = fopen($file_path, "r")) !== false) {
        // Skip header row
        fgetcsv($handle, 1000, ",");
        $row_number++;

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            $row_number++;

            if (count($data) < 3) {
                $skipped_rows[] = "Row {$row_number}: Invalid column count.";
                continue;
            }

            $location_name = trim($data[0]);
            $full_postcode = trim($data[1]);
            $short_postcode = trim($data[2]);

            if (empty($location_name) || empty($full_postcode)) {
                $skipped_rows[] = "Row {$row_number}: 'Location' or 'Full Postcode' is empty.";
                continue;
            }

            $term = null;
            $term_by_location = get_terms([
                'taxonomy'   => 'location', 'name' => $location_name,
                'hide_empty' => false, 'number' => 1,
            ]);

            if (!is_wp_error($term_by_location) && !empty($term_by_location)) {
                $term = $term_by_location[0];
            } else {
                $combined_name = $location_name . ' ' . $short_postcode;
                $term_by_combined = get_terms([
                    'taxonomy'   => 'location', 'name' => $combined_name,
                    'hide_empty' => false, 'number' => 1,
                ]);

                if (!is_wp_error($term_by_combined) && !empty($term_by_combined)) {
                    $term = $term_by_combined[0];
                }
            }

            if ($term) {
                update_field('postcode', $full_postcode, 'location_' . $term->term_id);
                $updated_count++;
            } else {
                $skipped_rows[] = "Row {$row_number}: No matching term found for '{$location_name}' or '{$location_name} {$short_postcode}'.";
            }
        }
        fclose($handle);
    }
    
    set_transient('lpi_import_results', ['updated' => $updated_count, 'skipped' => $skipped_rows], 60);

    wp_safe_redirect(add_query_arg('page', 'location_postcode_importer', admin_url('tools.php')));
    exit;
}

/**
 * Displays admin notices.
 */
function lpi_display_admin_notices() {
    if ($results = get_transient('lpi_import_results')) {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>Import Complete!</strong> Successfully updated <strong><?php echo intval($results['updated']); ?></strong> term(s).</p>
            <?php if (!empty($results['skipped'])): ?>
                <p><strong><?php echo count($results['skipped']); ?></strong> row(s) were skipped:</p>
                <ul style="list-style: disc; margin-left: 20px; max-height: 200px; overflow-y: auto;">
                    <?php foreach ($results['skipped'] as $skipped_row): ?>
                        <li><?php echo esc_html($skipped_row); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        <?php
        delete_transient('lpi_import_results');
    }
}
add_action('admin_notices', 'lpi_display_admin_notices');

function lpi_admin_notice_error_upload() {
    echo '<div class="notice notice-error is-dismissible"><p>Error uploading file. Please try again.</p></div>';
}

function lpi_admin_notice_error_file_type() {
    echo '<div class="notice notice-error is-dismissible"><p>Invalid file type. Please upload a valid .csv file.</p></div>';
}

function lpi_admin_notice_error_acf() {
    echo '<div class="notice notice-error is-dismissible"><p>The Advanced Custom Fields (ACF) plugin is not active. This plugin requires ACF to function.</p></div>';
}

// --- Display Postcode in Admin Column ---

add_filter('manage_edit-location_columns', 'lpi_add_location_postcode_column_header');
function lpi_add_location_postcode_column_header($columns) {
    $columns['postcode'] = 'Postcode';
    return $columns;
}

add_action('manage_location_custom_column', 'lpi_display_location_postcode_column_content', 10, 3);
function lpi_display_location_postcode_column_content($content, $column_name, $term_id) {
    if ('postcode' === $column_name) {
        if (function_exists('get_field')) {
            $postcode = get_field('postcode', 'location_' . $term_id);
            echo $postcode ? esc_html($postcode) : '—';
        } else {
            echo '<small>ACF not active</small>';
        }
    }
}

add_filter('manage_edit-location_sortable_columns', 'lpi_make_postcode_column_sortable');
function lpi_make_postcode_column_sortable($sortable_columns) {
    $sortable_columns['postcode'] = 'postcode';
    return $sortable_columns;
}

// **FIXED SORTING LOGIC**
// This is the new, correct approach.
add_action('load-edit-tags.php', 'lpi_register_term_sorting');
function lpi_register_term_sorting() {
    // Get the current screen to check which taxonomy we are on.
    $screen = get_current_screen();

    // Only apply our sorting logic on the 'location' taxonomy screen.
    if ($screen && 'edit-location' === $screen->id) {
        add_filter('terms_clauses', 'lpi_sort_by_postcode_column_clauses', 10, 3);
    }
}

/**
 * Modifies the database query clauses to sort by the postcode meta value.
 *
 * @param array $clauses    The clauses for the query.
 * @param array $taxonomies The taxonomies being queried.
 * @param array $args       The query args.
 * @return array The modified clauses.
 */
function lpi_sort_by_postcode_column_clauses($clauses, $taxonomies, $args) {
    // Check if we are sorting by our custom column.
    if (isset($_GET['orderby']) && 'postcode' === $_GET['orderby'] && function_exists('get_field')) {
        global $wpdb;

        // Join the termmeta table to be able to sort by meta_value.
        $clauses['join'] .= " LEFT JOIN {$wpdb->termmeta} AS tm ON t.term_id = tm.term_id AND tm.meta_key = 'postcode'";
        
        // Order by the meta_value. Use the 'ASC' or 'DESC' from the URL.
        $order = (isset($_GET['order']) && 'desc' === strtolower($_GET['order'])) ? 'DESC' : 'ASC';
        $clauses['orderby'] = "ORDER BY tm.meta_value";
        $clauses['order'] = $order;
    }

    return $clauses;
}

