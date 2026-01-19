/* eslint-disable */

import { Carousel, Collapse, Modal, Offcanvas } from "bootstrap";

Array.from(document.querySelectorAll(".accordion")).forEach(
  (accordion) => new Collapse(accordion)
);

Array.from(document.querySelectorAll(".carousel")).forEach(
  (carousel) => new Carousel(carousel)
);

Array.from(document.querySelectorAll(".modal")).forEach(
  (modal) => new Modal(modal)
);

Array.from(document.querySelectorAll(".offcanvas")).forEach(
  (offcanvas) => new Offcanvas(offcanvas)
);

/* show close icon on hamburger click */
// const navbarToggler = document.querySelector( '.site-header .navbar-toggler' );
// navbarToggler.addEventListener( 'click', function() {
// 	const isExpanded = this.getAttribute( 'aria-expanded' );

// 	if ( isExpanded === 'false' ) {
// 		this.setAttribute( 'aria-expanded', 'true' );
// 	} else {
// 		this.setAttribute( 'aria-expanded', 'false' );
// 	}
// } );

/* Show controls only video is played */

const videos = document.querySelectorAll(".nwr-video");
const playButtons = document.querySelectorAll(".play-btn");

function togglePlay() {
  const video = this.previousElementSibling;
  if (video.paused) {
    video.play();
    this.classList.add("d-none");
  } else {
    video.pause();
    this.classList.remove("d-none");
  }
}

for (let i = 0; i < videos.length; i++) {
  const video = videos[i];
  const playButton = playButtons[i];

  video.addEventListener("click", function () {
    if (this.paused) {
      this.play();
      playButton.classList.add("d-none");
    } else {
      this.pause();
      playButton.classList.remove("d-none");
    }
  });

  playButton.addEventListener("click", togglePlay);
}

/* enable apply now button only when checkbox is checked. */
document.addEventListener("DOMContentLoaded", function () {
  const checkbox = document.getElementById("confirmDistance");
  const applyButton = document.getElementById("applyButton");
  const confirmationModal = document.getElementById("confirmationModal");

  if (checkbox && applyButton && confirmationModal) {
    const confirmationModalModal = new Modal(confirmationModal);

    confirmationModalModal._element.addEventListener(
      "hidden.bs.modal",
      function () {
        checkbox.checked = false;
        applyButton.setAttribute("disabled", "");
      }
    );

    checkbox.addEventListener("change", function () {
      if (checkbox.checked) {
        applyButton.removeAttribute("disabled");
      } else {
        applyButton.setAttribute("disabled", "");
      }
    });
  }
});

jQuery(document).ready(function ($) {
  // Find the Navigation Menu widget
  var navMenuWidgets = $(".widget_nav_menu");

  // Loop through each widget
  navMenuWidgets.each(function () {
    var widget = $(this);

    // Find the menu within the widget
    var menu = widget.find(".menu");

    // Add the role attribute to the menu
    menu.attr("role", "menu");
  });

  /* close modal and takes to the location map section */

  $("#checkCommute").click(function (e) {
    $("#confirmationModal").modal("hide");
    var jump = $(this).attr("href");
    var new_position = $(jump).offset();
    console.log(jump);
    $("html, body")
      .stop()
      .animate({ scrollTop: new_position.top - 30 }, 500);
    e.preventDefault();
  });

  // Set all carousel items to the same height
  function carouselNormalization() {
    (window.heights = []), //create empty array to store height values
      window.tallest; //create variable to make note of the tallest slide

    function normalizeHeights() {
      jQuery(".carousel-inner .carousel-item").each(function () {
        //add heights to array
        window.heights.push(jQuery(this).outerHeight());
      });
      window.tallest = Math.max.apply(null, window.heights); //cache largest value
      jQuery(".carousel-inner .carousel-item").each(function () {
        jQuery(this).css("min-height", tallest + "px");
      });
    }
    normalizeHeights();

    jQuery(window).on("resize orientationchange", function () {
      (window.tallest = 0), (window.heights.length = 0); //reset vars
      jQuery(".carousel-inner .carousel-item").each(function () {
        jQuery(this).css("min-height", "0"); //reset min-height
      });

      normalizeHeights(); //run it again
    });
  }

  jQuery(document).ready(function () {
    carouselNormalization();

    $(window).scroll(function () {
      var scroll = $(window).scrollTop();

      if (scroll >= 500) {
        $(".backtotop").removeClass("d-none");
      } else {
        $(".backtotop").addClass("d-none");
      }
    });
  });

  var sections = $(".application-step");

  $(window).on("scroll", function () {
    var scrollPosition = $(this).scrollTop();
    var windowHeight = $(this).height();

    // Calculate the middle of the window
    var windowMiddle = scrollPosition + windowHeight / 2;

    sections.each(function () {
      var section = $(this);
      var sectionTop = section.offset().top;
      var sectionHeight = section.height();

      if (
        windowMiddle >= sectionTop &&
        windowMiddle <= sectionTop + sectionHeight
      ) {
        section.addClass("add-hover");
      } else {
        section.removeClass("add-hover");
      }
    });
  });

  /* interactive map */
  jQuery(".prose ul ul li")
    .hover(function () {
      var areaID = $(this).children("span").text();
      $("svg > a").each(function () {
        var text = $(this).find("text").text();
        if (text === areaID) {
          $(this).removeClass("tw-opacity-50");
        }
      });
    })
    .mouseleave(function () {
      $("svg > a").addClass("tw-opacity-50");
    });
});

/* offcanvas menu */
const myOffcanvas = new Offcanvas(
  document.getElementById("navbarSupportedContent")
);
myOffcanvas._element.addEventListener("show.bs.offcanvas", function () {
  document.querySelector('.navbar.navbar-expand-lg').classList.add("offcanvas-opened");
});

myOffcanvas._element.addEventListener("hidden.bs.offcanvas", function () {
  document.querySelector('.navbar.navbar-expand-lg').classList.remove("offcanvas-opened");
});
