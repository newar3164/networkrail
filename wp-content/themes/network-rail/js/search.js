/* eslint-disable */

jQuery(function ($) {
  var currentPage = 1; // Store the current page number
  var maxPages = 1; // Store the total number of pages

  // Function to load jobs
  function loadJobs(paged) {
    var jobs = getQueryVariable("jobs");
    var searchText = getQueryVariable("searchText");
    var postcode = getQueryVariable("postCode");

    // Set the search input value
    $(".search-form input.search-text").val(searchText);

    // get postcode value
    $(".search-form .postcode").val(postcode);

    $.ajax({
      type: "GET",
      url: ajax_params.ajax_url,
      data: {
        action: "search_filter",
        jobs: jobs,
        searchText: searchText,
        postCode: postcode,
        paged: currentPage,
      },
      beforeSend: function () {
        $(".category-filter .form-check").each(function () {
          var select = $(this);

          // Disable options
          select.find("input").each(function () {
            var option = $(this);
            option.prop("disabled", true);
          });
        });
      },
      success: function (data) {
        // Hide loader here
        var filteredData = $(data).not('.marker');
        $(".search-result").append(filteredData);

        updateURL(paged);

        var html = $.parseHTML(data);

        // Show the "Search results" title and "Load More" button
        //$(".search-result-section h2").show();
        $(".search-result-section .load-more-button").show();

        // Initialize an array to store the job details
        var mergedIds = [];

        $(html)
          .find("[data-term-ids]")
          .each(function () {
            var termIdsStr = $(this).attr("data-term-ids");
            if (termIdsStr) {
              var termIds = termIdsStr.split(",");
              mergedIds = mergedIds.concat(termIds);
            }
          });

        // Disable options not found in mergedIds
        $(".category-filter .form-check").each(function () {
          var select = $(this);
        });

        // enable options
        $(".category-filter .form-check").each(function () {
          var select = $(this);

          // Disable options
          select.find("input").each(function () {
            var option = $(this);
            option.prop("disabled", false);
          });
        });

        // Update the map based on the selected role
        debouncedUpdateMap();
      },

      complete(xhr) {
        // Get the max number of pages from the response header
        const totalPagesHeader = xhr.getResponseHeader("X-WP-TotalPages");

        if (totalPagesHeader) {
          maxPages = parseInt(totalPagesHeader, 10);
        }

        // Hide "Load More" button if no more posts to load
        if (currentPage >= maxPages) {
          $(".load-more-button").hide();
        } else {
          $(".load-more-button").show();
        }
      },

      error: function () {
        $(".search-result").html("<p>There has been an error</p>");
      },
    });
  }

  // Function to debounce the updateMap function
  function debounce(func, wait, immediate) {
    var timeout;

    return function executedFunction() {
      var context = this;
      var args = arguments;

      var later = function () {
        timeout = null;
        if (!immediate) func.apply(context, args);
      };

      var callNow = immediate && !timeout;

      clearTimeout(timeout);

      timeout = setTimeout(later, wait);

      if (callNow) func.apply(context, args);
    };
  }


  var debouncedUpdateMap = debounce(updateMap, 300); 


  // update map locations
  function updateMap() {

    var button = $('.postcode-form .btn');

    // Disable the button
    button.prop('disabled', true);

    // Get the selected term ID
    var selectedTermId = $(".category-filter .form-check input:checked").val();

    // get postcode value
    var postcode = $(".search-form .postcode").val();

    $.ajax({
      type: "GET",
      url: ajax_params.ajax_url,
      data: {
        action: "update_map",
        term_id: selectedTermId,
        postCode: postcode,
      },
      success: function (response) {
        // Update the map with the response data
        if(response.includes('marker')) {
          $(".acf-map").html(response);
          $(".acf-map").each(function () {
            var map = initMap($(this));
          });
        } else {
          $(".acf-map").html(`
          <div class="d-flex align-items-center flex-wrap h-100 justify-content-center">
          <div class="row g-4 g-lg-5 justify-content-center align-items-center px-4">
            <div class="col-auto text-lg-start flex-lg-1">
                  <h2 class="mb-0 fw-normal">Cant find a role near you?</h2>
              
                  <p class="text-xl pt-3">Register your interest to be notified when we open new roles in your location.</p>
                    </div>
              <div class="col-auto text-lg-end">
                      <a class="btn btn-primary" href="https://networkrailcandidate.ambertrack.global/ryisignallers/CandidateLogin.aspx?logout=true" target="_blank">Register your interest</a>
                    </div>
            </div>
          </div>`
          );
        } 
      },
      complete: function () {
        button.prop('disabled', false);
      },
    });
  }

  $(".postcode-form button").on("click", function () {
      //loadJobs();
  })

  // Function to get query variable value
  function getQueryVariable(variable) {
    var query = window.location.search.substring(1);
    var vars = query.split("&");
    for (var i = 0; i < vars.length; i++) {
      var pair = vars[i].split("=");
      if (decodeURIComponent(pair[0]) === variable) {
        return decodeURIComponent(pair[1]);
      }
    }
    return "";
  }

  // Function to get search input value
  function getSearchValue() {
    return $(".search-form input.searchText").val();
  }

  // Check if query parameters exist
  function hasQueryParameters() {
    return window.location.search.length > 0;
  }

  // Load jobs on page load or URL access
  if (hasQueryParameters()) {
    var jobs = getQueryVariable("jobs");


    var searchText = getQueryVariable("searchText");

    var postcode = getQueryVariable("postCode");

    if (jobs || searchText || postcode) {
      const parentDiv = $(".search-filters");
      parentDiv.addClass("open");

      //loadJobs(getQueryVariable("paged"));
      selectFilterValues();
      debouncedUpdateMap();
    }
  }

  // Event handler for filter select change
  $(".category-filter:not(.programme-filter) .form-check input").on(
    "change",
    function () {
      currentPage = 1;
      maxPages = 1; // Reset max pages
      $(".search-result").empty();
      updateURL();
      loadJobs();
    }
  );

  $(".programme-filter .form-check input").on("change", function () {
    let parentFilter = $(
      ".category-filter:not(.programme-filter) .form-check input"
    );
    parentFilter.prop("checked", false);
    parentFilter.prop("disabled", false);
    //parentFilter.trigger("change");
    currentPage = 1;
    maxPages = 1; // Reset max pages
    $(".search-result").empty();
    updateURL();
    loadJobs();
  });

  // Event handler for when input search is change
  // $(".search-form input.form-control").on("change", function () {
  //   updateURL();
  //   loadJobs();
  // });

  // Event handler for when input search is change
  $(".search-form").on("submit", function (e) {
    e.preventDefault();
    currentPage = 1;
    maxPages = 1; // Reset max pages
    // Clear search results
    $(".search-result").html("");
    updateURL();
    loadJobs();
  });

  // "Load More" button click event
  $("body").on("click", ".load-more-button", function (e) {
    e.preventDefault();
    $(this).remove();
    currentPage++;
    loadJobs(); // Load more posts
  });

  // Event handler for search input keyup
  var timeoutId;
  $(".search-form input.search-text").on("keyup", function (e) {
    if (e.keyCode === 27) {
      $(this).val("");
    }

    // Clear the previous timeout
    clearTimeout(timeoutId);

    currentPage = 1;
    maxPages = 1; // Reset max pages

    // Clear search results
    //$(".search-result").html("");
    //timeoutId = setTimeout(loadJobs, 1000);
    timeoutId = setTimeout(function () {
      $(".search-result").html("");
      loadJobs();
    }, 1000);
    //$(".category-filter .form-check input").trigger("change");
    updateURL();
  });

  // Function to select filter values based on URL parameters
  function selectFilterValues() {
    var jobs = getQueryVariable("jobs");
    var searchText = getQueryVariable("searchText");
    var postcode = getQueryVariable("postCode");

    if (jobs) {
      var jobArray = jobs.split("&").filter(function (item) {
        return item.includes("[]=");
      });

      // Clear previous selections
      var jobValues = [];
      jobArray.forEach(function (job) {
        var jobValue = job.split("[]=")[1];

        jobValues.push(jobValue);

        jobValues.forEach(function (value) {
          $(".category-filter .form-check input[value='" + value + "']").prop(
            "checked",
            true
          );
        });
        //$(".category-filter .form-check input").selectpicker("val", jobValues);
      });
      $(".category-filter .form-check input").trigger("change");
    }

    if (searchText) {
      $(".search-form input.search-text").val(searchText);
    }

    if (postcode) {
      $(".search-form input.postcode").val(postcode);
    }
  }

  // Function to update browser URL with filter parameters
  function updateURL(paged) {
    var jobs = "";
    $(".category-filter input:checked").each(function () {
      var val = $(this).attr("value");
      var tax = $(this).attr("name");
      if (val) {
        jobs += "&" + tax + "[]=" + val;
      }
    });
    var searchText = getSearchValue();
    var postcode = $(".search-form input.postcode").val();
    paged = paged || getQueryVariable("paged") || 1;

    var url = window.location.href.split("?")[0];
    var params = {};

    if (jobs) {
      params.jobs = jobs;
    }
    if (searchText) {
      params.searchText = searchText;
    }
    if (postcode) {
      params.postCode = postcode;
    }
    if (paged) {
      params.paged = paged;
    }

    var queryString = $.param(params);
    var newURL = url;

    if (queryString) {
      newURL += "?" + queryString;
    }

    window.history.replaceState({}, "", newURL);
  }

  $("#clearForm").click(function (e) {
    e.preventDefault();

    // Clear the input field
    $(".search-form input.searchtext").val("");
    $(".search-form input.postcode").val("");
    $(".category-filter .form-check input").prop("checked", false);
    currentPage = 1;
    maxPages = 1; // Reset max pages
     // Clear search results
     $(".search-result").html("");
     // Hide the "Search results" title and "Load More" button
     //$(".search-result-section h2").hide();
     $(".search-result-section .load-more-button").hide();
    updateURL();
    loadJobs();
  });

  /**
   * initMap
   *
   * Renders a Google Map onto the selected jQuery element
   *
   * @date    22/10/19
   * @since   5.8.6
   *
   * @param   jQuery $el The jQuery element.
   * @return  object The map instance.
   */
  function initMap($el) {
    // Find marker elements within map.
    var $markers = $el.find(".marker");

    // Create gerenic map.
    var mapArgs = {
      zoom: $el.data("zoom") || 16,
      mapTypeId: google.maps.MapTypeId.ROADMAP,
    };
    var map = new google.maps.Map($el[0], mapArgs);

    // Add markers.
    map.markers = [];
    $markers.each(function () {
      initMarker($(this), map);
    });

    // Center map based on markers.
    centerMap(map);

    // Return map instance.
    return map;
  }

  /**
   * initMarker
   *
   * Creates a marker for the given jQuery element and map.
   *
   * @date    22/10/19
   * @since   5.8.6
   *
   * @param   jQuery $el The jQuery element.
   * @param   object The map instance.
   * @return  object The marker instance.
   */
  function initMarker($marker, map) {
    // Get position from marker.
    var lat = $marker.data("lat");
    var lng = $marker.data("lng");
    var latLng = {
      lat: parseFloat(lat),
      lng: parseFloat(lng),
    };

    // Create marker instance.
    var marker = new google.maps.Marker({
      position: latLng,
      map: map,
    });

    // Append to reference for later use.
    map.markers.push(marker);

    // If marker contains HTML, add it to an infoWindow.
    if ($marker.html()) {
      // Create info window.
      var infowindow = new google.maps.InfoWindow({
        content: $marker.html(),
        maxWidth: 320
      });

      // Show info window when marker is clicked.
      google.maps.event.addListener(marker, "click", function () {
        infowindow.open(map, marker);
      });
    }
  }

  /**
   * centerMap
   *
   * Centers the map showing all markers in view.
   *
   * @date    22/10/19
   * @since   5.8.6
   *
   * @param   object The map instance.
   * @return  void
   */
  function centerMap(map) {
    // Create map boundaries from all map markers.
    var bounds = new google.maps.LatLngBounds();
    map.markers.forEach(function (marker) {
      bounds.extend({
        lat: marker.position.lat(),
        lng: marker.position.lng(),
      });
    });

    // Case: Single marker.
    if (map.markers.length == 1) {
      map.setCenter(bounds.getCenter());

      // Case: Multiple markers.
    } else {
      map.fitBounds(bounds);
    }
  }

  // Render maps on page load.
  $(document).ready(function () {
    $(".acf-map").each(function () {
      var map = initMap($(this));
    });
  });
});

// for mobile version
document.addEventListener('shown.bs.offcanvas', function (event) {
    const offcanvas = event.target

    // Grab the backdrop relative to this offcanvas
    const backdrop = offcanvas.parentNode.querySelector('.offcanvas-backdrop')

    if (!backdrop) return

    // Move the backdrop **after the nav**
    const nav = document.querySelector('nav')
    if (nav) {
        nav.insertAdjacentElement('afterend', backdrop)
    }
})