<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://kespoke.co.uk
 * @since      1.0.0
 *
 * @package    Nwr_Amberjack_Feed
 * @subpackage Nwr_Amberjack_Feed/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Nwr_Amberjack_Feed
 * @subpackage Nwr_Amberjack_Feed/includes
 * @author     Kespoke <daniel@kespoke.co.uk>
 */
class Nwr_Amberjack_Feed_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'nwr-amberjack-feed',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
