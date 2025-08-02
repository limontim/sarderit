/*============================================================
 # Template Name: Enexus - Business Consulting HTML5 Template
 # Template URI: https://webextheme.com/html/enexus-html/
 # Description: Business Consulting HTML5 Template
 # Author: Enexus
 # Author URI: https://themeforest.net/user/webextheme
 # Version: 1.0
/*============================================================

/*========================================
---------- [JS_INDEXING_START] -----------
==========================================
## [_Prealoder_Default]
## [_Mobile_Menu_Start]
## [_Progress_Bar]
## [_Accordion]
## [_Owl_Carousel]
--## [_Testimonial_Carousel]
--## [_Testimonial_Items_3col]
--## [_Testimonial_Items_5col]
## [_Client_Items]
## [_Sticky_Header]
## [_Inline_Data_Attribute]
## [_MagnificPopUp]
## [_Portfolio_Filter]
## [_CounterUp]
## [_Wow]
==========================================
--------- [JS_INDEXING_END] --------------
==========================================
*/

(function($) {
  "use strict";
/*=============================================*/
/*---------- [_Prealoder_Default] -------------*/
/*=============================================*/
  $(window).on('load', function() {
    $('#preloader').delay(150).fadeOut(300);
    var backtoTop = $('.back-to-top')
    backtoTop.fadeOut();
  });

/*=============================================*/
/*---------- [_Mobile_Menu_Start] -------------*/
/*=============================================*/
  $('#mobile-menu').meanmenu({
    meanMenuContainer: '.mobile-menu',
    meanScreenWidth: "991",
    meanRevealPosition: "left",
  });

  $('#mobile-menu-right').meanmenu({
    meanMenuContainer: '.mobile-menu-right',
    meanScreenWidth: "991",
    meanRevealPosition: "right",
  });

/*=============================================*/
/*------------- [_Progress_Bar] ---------------*/
/*=============================================*/
  if ($('.progress-line').length) {
    $('.progress-line').appear(function() {
      var el = $(this);
      var percent = el.data('width');
      $(el).css('width', percent + '%');
    }, {
      accY: 0
    });
  }    
  if ($('.count-box').length) {
    $('.count-box').appear(function() {
      var $t = $(this),
        n = $t.find(".count-text").attr("data-stop"),
        r = parseInt($t.find(".count-text").attr("data-speed"), 10);
      if (!$t.hasClass("counted")) {
        $t.addClass("counted");
        $({
          countNum: $t.find(".count-text").text()
        }).animate({
          countNum: n
        }, {
          duration: r,
          easing: "linear",
          step: function() {
            $t.find(".count-text").text(Math.floor(this.countNum));
          },
          complete: function() {
            $t.find(".count-text").text(this.countNum);
          }
        });
      }
    }, {
      accY: 0
    });
  }

/*=============================================*/
/*--------------- [_Accordion] ----------------*/
/*=============================================*/
  $(".accordion-header").on("click", function(e) {
	  // self clicking close
    if ($(this).next(".accordion-body").hasClass("active")) {
      $(this).next(".accordion-body").removeClass("active").slideUp()
      $(this).children("span").removeClass("fa-minus").addClass("fa-plus")
    } 
    else {
      $(".accordion-item .accordion-body").removeClass("active").slideUp()
      $(".accordion-item .accordion-header span").removeClass("fa-minus").addClass("fa-plus");
      $(this).next(".accordion-body").addClass("active").slideDown()
      $(this).children("span").removeClass("fa-plus").addClass("fa-minus")
    }
  })

/*=============================================*/
/*------------- [_Owl_Carousel] ---------------*/
/*=============================================*/

  /*------------- [_Testimonial_Carousel] ------*/
  function service_carousel() {
  var owl = $(".testimonial-items");
    owl.owlCarousel({
      loop: true,
      margin: 30,
      autoplay: true,
      autoplayTimeout: 8000,
      nav: true,
      dots: false,
      navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
      responsive: {
        0: {
          items: 1
        },
        767: {
          items: 1
        },
        1000: {
          items: 2
        }
      }
    });
  }
  service_carousel();

  /*------------- [_Testimonial_Items_3col] ------*/
  function testimonial_items_3col() {
  var owl = $(".testimonial-items-3col");
    owl.owlCarousel({
      loop: true,
      margin: 30,
      autoplay: true,
      autoplayTimeout: 8000,
      nav: true,
      dots: false,
      navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
      responsive: {
        0: {
          items: 1
        },
        767: {
          items: 2
        },
        1000: {
          items: 3
        }
      }
    });
  }
  testimonial_items_3col();

  /*------------- [_Testimonial_Items_5col] ------*/
  function testimonial_items_5col() {
  var owl = $(".team-items-5col");
    owl.owlCarousel({
    loop: true,
    margin: 30,
    autoplay: true,
    autoplayTimeout: 8000,
    nav: true,
    dots: false,
    navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
    responsive: {
      0: {
        items: 1
      },
      425: {
        items: 2
      },
      768: {
        items: 3
      },
      1024: {
        items: 4
      },
      1440: {
        items: 5
      }
    }
  });
  }
  testimonial_items_5col();

  /*------------- [_Client_Items] ------*/
  function client_items() {
  var owl = $(".client-items");
    owl.owlCarousel({
      loop: true,
      margin: 30,
      autoplay: true,
      autoplayTimeout: 8000,
      nav: false,
      dots: false,
      navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
      responsive: {
        0: {
          items: 1
        },
        425: {
          items: 2
        },
        768: {
          items: 4
        },
        1024: {
          items: 5
        },
        1440: {
          items: 6
        }
      }
    });
  }
  client_items();

/*=============================================*/
/*---------- [_Inline_Data_Attribute] ---------*/
/*=============================================*/
  var sectionBgImg = $(".bg-img, .footer, section, div");
  sectionBgImg.each(function(indx) {
    if ($(this).attr("data-background")) {
      $(this).css("background-image", "url(" + $(this).data("background") + ")");
    }
  });

/*=============================================*/
/*-------------- [_Sticky_Header] -------------*/
/*=============================================*/
  $(window).on('scroll', function() {
    if ($(window).scrollTop() > 112) {
      $('.header-navigation-area.two-layers-header').addClass('fixed');
    } else {
      $('.header-navigation-area').removeClass('fixed');
    }
  });
  $(window).on('scroll', function() {
    if ($(window).scrollTop() > 165) {
      $('.header-navigation-area.three-layers-header').addClass('fixed');
    } else {
      $('.header-navigation-area.three-layers-header').removeClass('fixed');
    }
  });

/*=============================================*/
/*--------------- [_MagnificPopUp] ------------*/
/*=============================================*/
  $('.popup-load').magnificPopup({
    type: 'iframe',
    gallery: {
      enabled: true
    }
  });
  $('.img-popup').magnificPopup({
    type: 'image',
    gallery: {
      enabled: true
    }
  });
  $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
    type: 'iframe',
    mainClass: 'mfp-fade',
    removalDelay: 160,
    preloader: false,
    fixedContentPos: false
  });

/*=============================================*/
/*------------ [_Portfolio_Filter] ------------*/
/*=============================================*/
  $("#container").imagesLoaded(function() {
    $(".project-filter").on("click", "li", function() {
      $('li').removeClass("active");
      $(this).addClass("active");
      var filterValue = $(this).attr("data-filter");
      $grid.isotope({
        filter: filterValue
      });
    });
    var $grid = $(".grid").isotope({
      itemSelector: ".grid-item",
      percentPosition: true,
      transitionDuration: ".6s"
    })
  });

/*=============================================*/
/*--------------- [_CounterUp] ----------------*/
/*=============================================*/
  $('.counter').counterUp({
    delay: 10,
    time: 1000
  });

/*=============================================*/
/*------------------ [_Wow] -------------------*/
/*=============================================*/
	if ($('.wow').length) {
	  var wow = new WOW({
	    boxClass: 'wow',
	    animateClass: 'animated',
	    offset: 0,
	    mobile: false,
	    live: true
	  });
	  wow.init();
	  }

}(jQuery));