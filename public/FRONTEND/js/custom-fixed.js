/*

Template:  Webster - Responsive Multi-purpose HTML5 Template
Author: potenzaglobalsolutions.com
Design and Developed by: potenzaglobalsolutions.com

NOTE: This file contains all scripts for the actual Template.

*/

/*================================================
[  Table of contents  ]
================================================

:: Predefined Variables
:: Tooltip
:: Preloader
:: Mega menu
:: Owl carousel
:: Raindrops
:: Php Contact Form
:: Counter
:: Isotope
:: Masonry
:: Magnific Popup
:: Back to top
:: Accordion
:: Audio video
:: Progressbar
:: Countdown
:: placeholder
:: Mobile slider
:: One page nav
:: NiceScroll
:: Mailchimp
:: PieChart
:: Datetimepicker
:: DataTable
:: Wow animation on scroll
:: Google.maps
:: Select
:: typer
:: Search
:: Cart
:: Menu left-header
:: Sidepanel
:: Slickslider
:: Javascript

======================================
[ End table content ]
======================================*/
//POTENZA var

 (function($){
  "use strict";
  var POTENZA = {};

  /*************************
  Predefined Variables
  *************************/
var $window = $(window),
    $document = $(document),
    $body = $('body'),
    $countdownTimer = $('.countdown'),
    $bar = $('.bar'),
    $pieChart = $('.round-chart'),
    $progressBar = $('.skill-bar'),
    $counter = $('.counter'),
    $datetp = $('.datetimepicker');
    
    // Définir le chemin des plugins
    var plugin_path = '/FRONTEND/js/plugins/';
    
    //Check if function exists
    $.fn.exists = function () {
        return this.length > 0;
    };

  /*************************
       Tooltip
  *************************/
  POTENZA.tooltip = function() {
    var $tooltip = $('[data-toggle="tooltip"]');
    if ($tooltip.exists()) {
      $tooltip.tooltip();
    }
  };

  /*************************
       Preloader
  *************************/
  POTENZA.preloader = function () {
       $("#load").fadeOut();
       $('#pre-loader').delay(0).fadeOut('slow');
  };

  /*************************
       Mega menu
  *************************/
  POTENZA.megaMenu = function () {
    // Simplifier le menu mega sans dépendance externe
    var nav = $('#menu');
    if (nav.exists()) {
      // Menu dropdown simple
      nav.find('.menu-links > li > a').on('click', function(e) {
        var $this = $(this);
        var $parent = $this.parent();
        var $submenu = $this.next('ul');
        
        if ($submenu.exists()) {
          e.preventDefault();
          $submenu.toggleClass('show');
        }
      });
    }
  };

  /*************************
       owl carousel
  *************************/
  POTENZA.carousel = function () {
    var owlslider = jQuery("div.owl-carousel");
    if(owlslider.length > 0) {
      owlslider.each(function () {
        var $this = $(this);
        $this.owlCarousel({
          items: 1,
          loop: true,
          margin: 10,
          nav: true,
          dots: true,
          autoplay: true,
          autoplayTimeout: 5000,
          autoplayHoverPause: true,
          responsive: {
            0: { items: 1 },
            600: { items: 2 },
            1000: { items: 3 }
          }
        });
      });
    }
  };

  /*************************
       Raindrops
  *************************/
  POTENZA.raindrops = function () {
    if ($('.raindrops').exists()) {
      $('#raindrops').raindrops({
        color:'#84ba3f',
        canvasHeight:50
      });
    }
  };

  /*************************
       PHP Contact Form
  *************************/
  POTENZA.contactform = function () {
    var $form = $('.contact-form');
    if ($form.exists()) {
      $form.on('submit', function(e) {
        e.preventDefault();
        var $this = $(this);
        $.ajax({
          url: $this.attr('action'),
          type: 'POST',
          data: $this.serialize(),
          success: function(response) {
            $this.find('.form-message').html(response).fadeIn();
            $this[0].reset();
          }
        });
      });
    }
  };

  /*************************
       counter
  *************************/
  POTENZA.counters = function () {
    var counter = jQuery(".counter");
    if(counter.length > 0) {
      $counter.each(function () {
        var $elem = $(this);
        $elem.appear(function () {
          $elem.find('.timer').countTo({
            from: 0,
            to: $elem.data('count'),
            speed: 2000,
            refreshInterval: 60
          });
        });
      });
    }
  };

  /*************************
         Isotope
  *************************/
  POTENZA.Isotope = function () {
    var $isotope = $(".isotope"),
        $itemElement = '.grid-item',
        $filters = $('.isotope-filters');
    if ($isotope.exists()) {
      $isotope.isotope({
        resizable: true,
        itemSelector: $itemElement,
        masonry: {
          gutterWidth: 10
        }
      });
      $filters.on('click', 'a', function () {
        var $this = $(this);
        $filters.find('a').removeClass('active');
        $this.addClass('active');
        var selector = $this.attr('data-filter');
        $isotope.isotope({filter: selector});
        return false;
      });
    }
  };

  /*************************
         masonry
  *************************/
  POTENZA.masonry = function () {
    var $masonry = $('.masonry-main .masonry'),
        $itemElement = '.masonry-main .masonry-item';
    if ($masonry.exists()) {
      $masonry.isotope({
        resizable: true,
        itemSelector: $itemElement,
        masonry: {
          gutterWidth: 15
        }
      });
    }
  };

  /*************************
  Magnific Popup
  *************************/
  POTENZA.mediaPopups = function () {
    if ($(".popup-single").exists() || $(".popup-gallery").exists() || $('.modal-onload').exists() || $(".popup-youtube, .popup-vimeo, .popup-gmaps").exists()) {
      if ($(".popup-single").exists()) {
        $('.popup-single').magnificPopup({type:'image'});
      }
      if ($(".popup-gallery").exists()) {
        $('.popup-gallery').magnificPopup({
          delegate: 'a.portfolio-img',
          type: 'image',
          gallery: {
            enabled: true,
            navigateByImgClick: true,
            preload: [0,1]
          },
          mainClass: 'mfp-fade'
        });
      }
      if ($(".popup-youtube, .popup-vimeo, .popup-gmaps").exists()) {
        $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
          disableOn: 700,
          type: 'iframe',
          mainClass: 'mfp-fade',
          removalDelay: 160,
          preloader: false,
          fixedContentPos: false
        });
      }
      if ($(".modal-onload").exists()) {
        $('.popup-modal').magnificPopup({
          type: 'inline'
        });
        $(document).on('click', '.popup-modal-dismiss', function (e) {
          e.preventDefault();
          $.magnificPopup.close();
        });
        $('.popup-modal').on('load', function() {
          $.magnificPopup.open({
            items: {
              src: this,
              type: 'inline'
            },
            callbacks: {
              open: function() {
                $('.navbar').css('margin-right', '0');
              }
            }
          });
        });
      }
    }
  };

  /*************************
      Back to top
  *************************/
  POTENZA.goToTop = function () {
    var $goToTop = $('#back-to-top');
    if ($goToTop.exists()) {
      $goToTop.on('click', function (e) {
        $('body,html').animate({
          scrollTop: 0
        }, 500);
        return false;
      });
      $(window).scroll(function() {
        if ($(this).scrollTop() > 500) {
          $goToTop.fadeIn();
        } else {
          $goToTop.fadeOut();
        }
      });
    }
  };

  /*************************
      Accordion
  *************************/
  POTENZA.accordion = function () {
    var $accordion = $('.accordion');
    if ($accordion.exists()) {
      $accordion.on('click', '.accordion-header', function(e) {
        e.preventDefault();
        var $this = $(this);
        var $parent = $this.closest('.accordion-item');
        var $content = $parent.find('.accordion-content');
        
        $parent.toggleClass('active');
        $content.slideToggle();
      });
    }
  };

  /*************************
      Audio video
  *************************/
  POTENZA.mediav = function () {
    if ($(".audio-video").exists()) {
      $('audio,video').mediaelementplayer();
    }
  };

  /*************************
      Progressbar
  *************************/
  POTENZA.progressBar = function () {
    if ($progressBar.exists()) {
      $progressBar.each(function () {
        var $elem = $(this),
          percent = $elem.attr('data-percent') || "100";
        $elem.css('width', percent + '%');
      });
    }
  };

  /*************************
      Countdown
  *************************/
  POTENZA.countdownTimer = function () {
    if ($countdownTimer.exists()) {
      $countdownTimer.downCount({
        date: '12/25/2024 12:00:00',
        offset: -4
      });
    }
  };

  /*************************
      placeholder
  *************************/
  POTENZA.placeholder = function () {
    var $placeholder = $('[placeholder]');
    if ($placeholder.exists()) {
      $placeholder.on('focus', function() {
        var $this = $(this);
        if ($this.val() === $this.attr('placeholder')) {
          $this.val('');
        }
      }).on('blur', function() {
        var $this = $(this);
        if ($this.val() === '' || $this.val() === $this.attr('placeholder')) {
          $this.val($this.attr('placeholder'));
        }
      });
    }
  };

  /*************************
      Mobile slider
  *************************/
  POTENZA.mobileslider = function () {
    var mobileslider = jQuery("#mobile-slider");
    if(mobileslider.length > 0) {
      $('#mobile-slider').zenith({
        layout: 'mobile-slider',
        slideSpeed: 450,
        autoplay: 2000,
        autoplaySpeed: 2000
      });
    }
  };

  /*************************
      One page nav
  *************************/
  POTENZA.onepagenav = function () {
    var $nav = $('.one-page-nav');
    if ($nav.exists()) {
      $nav.on('click', 'a', function(e) {
        e.preventDefault();
        var $this = $(this);
        var target = $this.attr('href');
        $('html, body').animate({
          scrollTop: $(target).offset().top
        }, 1000);
      });
    }
  };

  /*************************
        NiceScroll
  *************************/
  POTENZA.pniceScroll = function () {
    $(".scrollbar").niceScroll({
      scrollspeed: 150,
      mousescrollstep: 38,
      cursorwidth: 5,
      cursorborder: 0,
      cursorcolor: '#2a2a2a',
      autohidemode: true,
      zindex: 999,
      cursorborderradius: 0,
      scrollspeed: 60,
      mousescrollstep: 40,
      hwacceleration: true
    });
  };

  /*************************
     Mailchimp
  *************************/
  POTENZA.mailchimp = function () {
    var $subscribe = $('#subscribe');
    if ($subscribe.exists()) {
      $subscribe.on('submit', function(e) {
        e.preventDefault();
        var $this = $(this);
        $.ajax({
          url: $this.attr('action'),
          type: 'POST',
          data: $this.serialize(),
          success: function(response) {
            $this.find('.subscribe-result').html(response).fadeIn();
          }
        });
      });
    }
  };

  /*************************
     Magnific Popup
  *************************/
  POTENZA.mediaPopups = function () {
    if ($(".popup-single").exists() || $(".popup-gallery").exists() || $('.modal-onload').exists() || $(".popup-youtube, .popup-vimeo, .popup-gmaps").exists()) {
      if ($(".popup-single").exists()) {
        $('.popup-single').magnificPopup({type:'image'});
      }
      if ($(".popup-gallery").exists()) {
        $('.popup-gallery').magnificPopup({
          delegate: 'a.portfolio-img',
          type: 'image',
          gallery: {
            enabled: true,
            navigateByImgClick: true,
            preload: [0,1]
          },
          mainClass: 'mfp-fade'
        });
      }
      if ($(".popup-youtube, .popup-vimeo, .popup-gmaps").exists()) {
        $('.popup-youtube, .popup-vimeo, .popup-gmaps').magnificPopup({
          disableOn: 700,
          type: 'iframe',
          mainClass: 'mfp-fade',
          removalDelay: 160,
          preloader: false,
          fixedContentPos: false
        });
      }
    }
  };

  /****************************************************
          pieChart
  ****************************************************/
  POTENZA.pieChart = function () {
    if ($pieChart.exists()) {
      $pieChart.each(function () {
        var $elem = $(this),
          pieChartSize = $elem.attr('data-size') || "160",
          pieChartAnch = $elem.attr('data-anchor') || "center",
          pieChartColor = $elem.attr('data-color') || "#54E9CE",
          pieChartWidth = $elem.attr('data-width') || "10",
          pieChartStart = $elem.attr('data-start') || "0",
          pieChartEnd = $elem.attr('data-end') || "150";
        $elem.find('span, i').css({
          'width': pieChartSize + 'px',
          'height': pieChartSize + 'px',
          'line-height': pieChartSize + 'px'
        });
        $elem.easyPieChart({
          barColor: pieChartColor,
          trackColor: '#fff',
          scaleColor: false,
          scaleLength: false,
          lineCap: 'round',
          lineWidth: pieChartWidth,
          size: pieChartSize,
          animate: 1500,
          percent: pieChartStart,
          startAngle: pieChartAnch,
          onStop: function(e, ui) {
            $elem.find('span, i').css({
              'font-size': pieChartSize / 5 + 'px',
              'margin-top': -((pieChartSize / 5) / 2)
            });
          }
        }).on('update', function(e, ui) {
          $elem.find('span, i').css({
            'font-size': pieChartSize / 5 + 'px',
            'margin-top': -((pieChartSize / 5) / 2)
          });
        });
      });
    }
  };

  /*************************
      datetimepicker
  *************************/
  POTENZA.datetimepick = function () {
    if ($datetp.exists()) {
      $datetp.each(function(){
        var frmt = 'DD/MM/YYYY';
        if($(this).attr('data-format')) frmt = $(this).attr('data-format');
        $(this).datetimepicker({format: frmt});
      });
    }
  };

  /*************************
      DataTable
  *************************/
  POTENZA.datatables = function () {
    if ($('#datatable').exists()) {
      $('#datatable').DataTable();
    }
  };

  /*************************
      Wow animation on scroll
  *************************/
  POTENZA.wowanimation = function () {
    var $wow = $('.wow');
    if ($wow.exists()) {
      new WOW().init();
    }
  };

  /*************************
      Google.maps
  *************************/
  POTENZA.googlemap = function () {
    if ($('.g-map').exists()) {
      $('.g-map').each(function() {
        var $this = $(this);
        var $lat = $this.data('lat');
        var $long = $this.data('long');
        var $zoom = parseInt($this.data('zoom'));
        var $map = new GMaps({
          el: '.g-map',
          lat: $lat,
          lng: $long,
          scrollwheel: false,
          styles: [{"featureType":"water","stylers":[{"saturation":43},{"lightness":-11},{"hue":"#0088ff"}]},{"featureType":"road","elementType":"geometry.fill","stylers":[{"hue":"#ff0000"},{"saturation":-100},{"lightness":99}]},{"featureType":"road","elementType":"geometry.stroke","stylers":[{"color":"#808080"},{"lightness":54}]},{"featureType":"landscape.man_made","elementType":"geometry.fill","stylers":[{"color":"#ece2d9"}]},{"featureType":"poi.park","elementType":"geometry.fill","stylers":[{"color":"#ccdca1"}]},{"featureType":"road","elementType":"labels.text.fill","stylers":[{"color":"#767676"}]},{"featureType":"road","elementType":"labels.text.stroke","stylers":[{"color":"#ffffff"}]},{"featureType":"poi","stylers":[{"visibility":"off"}]},{"featureType":"landscape.natural","elementType":"geometry.fill","stylers":[{"visibility":"on"},{"color":"#b8cb93"}]},{"featureType":"road","elementType":"geometry.stroke","stylers":[{"color":"#b8cb93"}]},{"featureType":"roads","elementType":"labels.icon"},{"featureType":"landscape.man_made","elementType":"geometry.fill","stylers":[{"color":"#ccd2d3"}]}]
        });
        $map.addMarker({
          lat: $lat,
          lng: $long,
          icon: 'images/map-icon.png'
        });
      });
    }
  };

  /*************************
      select
  *************************/
  POTENZA.fancyselect = function () {
    if ($('.fancyselect').exists()) {
      $('select.fancyselect:not(.ignore)').niceSelect();
    }
  };

  /*************************
      typer
  *************************/
  POTENZA.typer = function () {
    if ($('.typer').exists()) {
      // Typer implementation
    }
  };

  /*************************
      Search
  *************************/
  POTENZA.search = function () {
    var $search = $('.search');
    if ($search.exists()) {
      $search.on('click', function(e) {
        e.preventDefault();
        $('.search-form').toggleClass('active');
      });
    }
  };

  /*************************
      Cart
  *************************/
  POTENZA.cart = function () {
    var $cart = $('.cart');
    if ($cart.exists()) {
      $cart.on('click', function(e) {
        e.preventDefault();
        $('.cart-dropdown').toggleClass('active');
      });
    }
  };

  /*************************
      Menu left-header
  *************************/
  POTENZA.menuleft = function () {
    var $menu = $('.menu-left');
    if ($menu.exists()) {
      $menu.on('click', function(e) {
        e.preventDefault();
        $('.left-header').toggleClass('active');
      });
    }
  };

  /*************************
      Sidepanel
  *************************/
  POTENZA.sidepanel = function () {
    var $sidepanel = $('.sidepanel');
    if ($sidepanel.exists()) {
      $sidepanel.on('click', function(e) {
        e.preventDefault();
        $('.sidepanel-panel').toggleClass('active');
      });
    }
  };

  /*************************
      Slickslider
  *************************/
  POTENZA.slickslider = function () {
    if ($('.slider-for').exists()) {
      $('.slider-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.slider-nav'
      });
      $('.slider-nav').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        asNavFor: '.slider-for',
        dots: true,
        centerMode: true,
        focusOnSelect: true
      });
    }
  };

  /*************************
      Javascript
  *************************/
  POTENZA.JavaScript = function () {
    // Custom JavaScript implementations
  };

  /*************************
      Initialisation
  *************************/
  $(document).ready(function () {
    POTENZA.tooltip();
    POTENZA.preloader();
    POTENZA.megaMenu();
    POTENZA.carousel();
    POTENZA.raindrops();
    POTENZA.contactform();
    POTENZA.counters();
    POTENZA.Isotope();
    POTENZA.masonry();
    POTENZA.mediaPopups();
    POTENZA.goToTop();
    POTENZA.accordion();
    POTENZA.mediav();
    POTENZA.progressBar();
    POTENZA.countdownTimer();
    POTENZA.placeholder();
    POTENZA.mobileslider();
    POTENZA.onepagenav();
    POTENZA.pniceScroll();
    POTENZA.mailchimp();
    POTENZA.pieChart();
    POTENZA.datetimepick();
    POTENZA.datatables();
    POTENZA.wowanimation();
    POTENZA.googlemap();
    POTENZA.fancyselect();
    POTENZA.typer();
    POTENZA.search();
    POTENZA.cart();
    POTENZA.menuleft();
    POTENZA.sidepanel();
    POTENZA.slickslider();
    POTENZA.JavaScript();
  });

 })(jQuery);
