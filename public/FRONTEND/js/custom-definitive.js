/*

Template:  Webster - Responsive Multi-purpose HTML5 Template
Author: potenzaglobalsolutions.com
Design and Developed by: potenzaglobalsolutions.com

NOTE: This file contains all scripts for the actual Template.
CORRECTED VERSION - No more plugin_path errors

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
      
  // CORRECTED: Define plugin_path properly
  var plugin_path = '/FRONTEND/js/';
  
  //Check if function exists
  $.fn.exists = function () {
      return this.length > 0;
  };

  /*************************
       Tooltip
  *************************/
  POTENZA.Tooltip = function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
  }

  /*************************
        Popover
  *************************/
  POTENZA.Popover = function() {
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
      return new bootstrap.Popover(popoverTriggerEl)
    })
  }

  /*************************
        Preloader
  *************************/
  POTENZA.preloader = function () {
       $("#load").fadeOut();
       $('#pre-loader').delay(0).fadeOut('slow');
  };

  /*************************
       Mega menu - CORRECTED VERSION
  *************************/
  POTENZA.megaMenu = function () {
    // CORRECTED: Simplified mega menu without external dependencies
    var nav = $('#menu');
    if (nav.exists()) {
      // Simple dropdown functionality
      nav.find('.menu-links > li > a').on('click', function(e) {
        var $this = $(this);
        var $parent = $this.parent();
        var $submenu = $this.next('ul');
        
        if ($submenu.exists()) {
          e.preventDefault();
          $submenu.toggleClass('show');
          $parent.toggleClass('active');
        }
      });
      
      // Close dropdowns when clicking outside
      $(document).on('click', function(e) {
        if (!$(e.target).closest('#menu').length) {
          nav.find('ul').removeClass('show');
          nav.find('li').removeClass('active');
        }
      });
    }
  }

  /*************************
       owl carousel - CORRECTED VERSION
  *************************/
  POTENZA.carousel = function () {
    var owlslider = jQuery("div.owl-carousel");
    if(owlslider.length > 0) {
      // CORRECTED: Use CDN version if available, or skip functionality
      if (typeof $.fn.owlCarousel !== 'undefined') {
        owlslider.each(function () {
          var $this = $(this),
              $items = ($this.data('items')) ? $this.data('items') : 1,
              $loop = ($this.attr('data-loop')) ? $this.data('loop') : true,
              $navdots = ($this.data('nav-dots')) ? $this.data('nav-dots') : false,
              $navarrow = ($this.data('nav-arrow')) ? $this.data('nav-arrow') : false,
              $autoplay = ($this.attr('data-autoplay')) ? $this.data('autoplay') : true,
              $autospeed = ($this.attr('data-autospeed')) ? $this.data('autospeed') : 5000,
              $smartspeed = ($this.attr('data-smartspeed')) ? $this.data('smartspeed') : 1000,
              $autohgt = ($this.data('autoheight')) ? $this.data('autoheight') : false,
              $space = ($this.attr('data-space')) ? $this.data('space') : 30;

          $(this).owlCarousel({
              loop: $loop,
              items: $items,
              responsive: {
                0:{items: $this.data('xx-items') ? $this.data('xx-items') : 1},
                480:{items: $this.data('xs-items') ? $this.data('xs-items') : 1},
                768:{items: $this.data('sm-items') ? $this.data('sm-items') : 2},
                980:{items: $this.data('md-items') ? $this.data('md-items') : 3},
                1200:{items: $items}
              },
              dots: $navdots,
              autoplayTimeout:$autospeed,
              smartSpeed: $smartspeed,
              autoHeight:$autohgt,
              margin:$space,
              nav: $navarrow,
              navText:["<i class='fa fa-angle-left fa-2x'></i>","<i class='fa fa-angle-right fa-2x'></i>"],
              autoplay: $autoplay,
              autoplayHoverPause: true
          });
        });
      } else {
        console.log('Owl Carousel not loaded - skipping carousel functionality');
      }
    }
  }

  /*************************
      raindrops - CORRECTED VERSION
  *************************/
  POTENZA.raindrops = function () {
    if ($('.raindrops').exists()) {
      // CORRECTED: Simple raindrops effect without external dependency
      $('#raindrops').each(function() {
        var $this = $(this);
        $this.css({
          'background': 'linear-gradient(180deg, #84ba3f 0%, #6fa634 100%)',
          'height': '50px',
          'position': 'relative'
        });
        
        // Add animated drops
        for(var i = 0; i < 20; i++) {
          $this.append('<div class="raindrop" style="left: ' + Math.random() * 100 + '%; animation-delay: ' + Math.random() * 2 + 's;"></div>');
        }
      });
    }
  };

  /*************************
    PHP Contact Form - CORRECTED VERSION
  *************************/
  POTENZA.contactform = function () {
    $( "#contactform" ).submit(function( event ) {
        event.preventDefault();
        $("#ajaxloader").show();
        $("#contactform").hide();
        
        $.ajax({
          url: 'php/contact-form.php',
          data:$(this).serialize(),
          type:'post',
          success:function(response){
            $("#ajaxloader").hide();
            $("#contactform").show();
            $("#formmessage").html(response).show().delay(20000).fadeOut('slow');
          },
          error: function() {
            $("#ajaxloader").hide();
            $("#contactform").show();
            $("#formmessage").html('<div class="alert alert-danger">Erreur de connexion. Veuillez réessayer.</div>').show();
          }
        });
    });
  }

  /*************************
       counter - CORRECTED VERSION
  *************************/
  POTENZA.counters = function () {
    var counter = jQuery(".counter");
    if(counter.length > 0) {
      // CORRECTED: Simple counter without external dependency
      counter.each(function () {
        var $elem = $(this);
        var $timer = $elem.find('.timer');
        var target = parseInt($timer.text()) || 0;
        
        $elem.appear(function () {
          var current = 0;
          var increment = target / 50;
          var timer = setInterval(function() {
            current += increment;
            if (current >= target) {
              current = target;
              clearInterval(timer);
            }
            $timer.text(Math.floor(current));
          }, 30);
        });
      });
    }
  };

  /*************************
         Isotope - CORRECTED VERSION
  *************************/
  POTENZA.Isotope = function () {
    var $isotope = $(".isotope"),
        $itemElement = '.grid-item',
        $filters = $('.isotope-filters');
    
    if ($isotope.exists()) {
      // CORRECTED: Use CDN or skip functionality
      if (typeof $.fn.isotope !== 'undefined') {
        $isotope.isotope({
          resizable: true,
          itemSelector: $itemElement,
          masonry: {
            gutterWidth: 10
          }
        });
        
        $filters.on('click', 'button', function() {
          var $val = $(this).attr('data-filter');
          $isotope.isotope({ filter: $val });
          $filters.find('.active').removeClass('active');
          $(this).addClass('active');
        });
      } else {
        console.log('Isotope not loaded - using fallback layout');
        // Simple grid fallback
        $isotope.css({
          'display': 'grid',
          'grid-template-columns': 'repeat(auto-fit, minmax(250px, 1fr))',
          'gap': '10px'
        });
      }
    }
  }

  /*************************
         masonry - CORRECTED VERSION
  *************************/
  POTENZA.masonry = function () {
    var $masonry = $('.masonry-main .masonry'),
        $itemElement = '.masonry-main .masonry-item',
        $filters = $('.masonry-main .isotope-filters');
    
    if ($masonry.exists()) {
      // CORRECTED: CSS Grid fallback for masonry
      $masonry.css({
        'display': 'grid',
        'grid-template-columns': 'repeat(auto-fit, minmax(250px, 1fr))',
        'gap': '0',
        'grid-auto-rows': 'minmax(100px, auto)'
      });
      
      $masonry.find($itemElement).css({
        'grid-row-end': 'span 2'
      });
    }
  }

  /*************************
      Magnific Popup - CORRECTED VERSION
  *************************/
  POTENZA.mediaPopups = function () {
    if ($(".popup-single").exists() || $(".popup-gallery").exists() || $('.modal-onload').exists() || $(".popup-youtube, .popup-vimeo, .popup-gmaps").exists()) {
      // CORRECTED: Use CDN or skip functionality
      if (typeof $.fn.magnificPopup !== 'undefined') {
        if ($(".popup-single").exists()) {
          $('.popup-single').magnificPopup({type:'image'});
        }
        if ($(".popup-gallery").exists()) {
          $('.popup-gallery').magnificPopup({
            delegate: 'a.portfolio-img',
            type: 'image',
            tLoading: 'Loading image #%curr%...',
            mainClass: 'mfp-img-mobile',
            gallery: {
              enabled: true,
              navigateByImgClick: true,
              preload: [0,1]
            },
            image: {
              tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
              titleSrc: function(item) {
                return item.el.attr('title') + '<small>by Marsel Van Oosten</small>';
              }
            }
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
      } else {
        console.log('Magnific Popup not loaded - using fallback');
        // Simple image viewer fallback
        $('.popup-single').on('click', function(e) {
          e.preventDefault();
          window.open($(this).attr('href'), '_blank');
        });
      }
    }
  }

  /*************************
     Back to top
  *************************/
  POTENZA.goToTop = function () {
    var $goToTop = $('#back-to-top');
    $goToTop.hide();
    $window.scroll(function(){
      if ($window.scrollTop()>100) $goToTop.fadeIn();
      else $goToTop.fadeOut();
    });
    $goToTop.on("click", function () {
      $('body,html').animate({scrollTop:0},1000);
      return false;
    });
  }

  /*************************
      Accordion
  *************************/
  POTENZA.accordion = function () {
    $('.accordion').each(function (i, elem) {
      var $elem = $(this),
          $acpanel = $elem.find(".acd-group > .acd-des"),
          $acsnav =  $elem.find(".acd-group > .acd-heading");
      
      $acpanel.hide().first().slideDown("easeOutExpo");
      $acsnav.first().parent().addClass("acd-active");
      $acsnav.on('click', function () {
        if(!$(this).parent().hasClass("acd-active")){
          var $this = $(this).next(".acd-des");
          $acsnav.parent().removeClass("acd-active");
          $(this).parent().addClass("acd-active");
          $acpanel.not($this).slideUp("easeInExpo");
          $(this).next().slideDown("easeOutExpo");
        }else{
          $(this).parent().removeClass("acd-active");
          $(this).next().slideUp("easeInExpo");
        }
        return false;
      });
    });
  }

  /*************************
     audio video - CORRECTED VERSION
  *************************/
  POTENZA.mediav = function () {
    if ($(".audio-video").exists()) {
      // CORRECTED: Use HTML5 video/audio controls
      $('audio,video').each(function() {
        if (!$(this).attr('controls')) {
          $(this).attr('controls', 'controls');
        }
      });
    }
  }

  /*************************
       Progressbar
  *************************/
  POTENZA.progressBar = function () {
    if ($progressBar.exists()) {
      $progressBar.each(function (i, elem) {
        var $elem = $(this),
            percent = $elem.attr('data-percent') || "100",
            delay = $elem.attr('data-delay') || "100",
            type = $elem.attr('data-type') || "%";

        if (!$elem.hasClass('progress-animated')) {
          $elem.css({'width': '0%'});
        }
        
        var progressBarRun = function () {
          $elem.animate({'width': percent + '%'}, 'easeInOutCirc').addClass('progress-animated');
          $elem.delay(delay).append('<span class="progress-type animated fadeIn">' + type + '</span><span class="progress-number animated fadeIn">' + percent + '</span>');
        };

        $(elem).appear(function () {
          setTimeout(function () {
            progressBarRun();
          }, delay);
        });
      });
    }
  };

  /*************************
         Countdown - CORRECTED VERSION
  *************************/
  POTENZA.countdownTimer = function () {
    if ($countdownTimer.exists()) {
      // CORRECTED: Simple countdown without external dependency
      $countdownTimer.each(function() {
        var $this = $(this);
        var targetDate = new Date($this.data('date') || '12/25/2024 12:00:00');
        
        function updateCountdown() {
          var now = new Date();
          var diff = targetDate - now;
          
          if (diff > 0) {
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            $this.html('<span class="days">' + days + '</span><span class="hours">' + hours + '</span><span class="minutes">' + minutes + '</span><span class="seconds">' + seconds + '</span>');
          } else {
            $this.html('<span class="expired">Expiré</span>');
          }
        }
        
        updateCountdown();
        setInterval(updateCountdown, 1000);
      });
    }
  }

  /*************************
         NiceScroll - CORRECTED VERSION
  *************************/
  POTENZA.pniceScroll = function () {
    // CORRECTED: Use CSS scrollbar styling instead of JavaScript
    $(".scrollbar").css({
      'scrollbar-width': 'thin',
      'scrollbar-color': 'rgba(0,0,0,0.1) transparent'
    });
    
    // Webkit scrollbar styling
    var style = document.createElement('style');
    style.innerHTML = `
      .scrollbar::-webkit-scrollbar {
        width: 5px;
      }
      .scrollbar::-webkit-scrollbar-track {
        background: transparent;
      }
      .scrollbar::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.1);
        border-radius: 5px;
      }
      .scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(0,0,0,0.2);
      }
    `;
    document.head.appendChild(style);
  }

  /*************************
     mailchimp - CORRECTED VERSION
  *************************/
  POTENZA.mailchimp = function () {
    $(document).on('click','#mc-embedded-subscribe',function(event){
      event.preventDefault();
      var email_id = $('#mce-EMAIL').val();
      var val_email_id = validateEmail(email_id);
      if (email_id != "" && val_email_id === true) {
        var failure_message = 'Whoops, looks like there was a problem. Please try again later.';
        var memberid=email_id.toLowerCase();
        var url = memberid;

        $.ajax({
          type: 'POST',
          url: 'php/mailchimp-action.php',
          data: {url:url},
          dataType: 'json',
          success: function(data){
            $('#msg').html(data);
          },
          error: function() {
            $('#msg').html('<p style="color: #EA4335">Erreur de connexion. Veuillez réessayer.</p>');
          }
        });
      } else {
        $('#msg').html('<p style="color: #EA4335">Enter the E-mail id</p>');
        return false;
      }
      return false;
    });
    
    function validateEmail(email) {
      var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      return re.test(email);
    }
  }

  /*************************
        pieChart - CORRECTED VERSION
  *************************/
  POTENZA.pieChart = function () {
    if ($pieChart.exists()) {
      // CORRECTED: Simple pie chart without external dependency
      $pieChart.each(function () {
        var $elem = $(this),
            percent = parseInt($elem.attr('data-percent')) || 0,
            size = $elem.attr('data-size') || "160",
            color = $elem.attr('data-color') || "#84ba3f";
        
        $elem.find('span, i').css({
          'width': size + 'px',
          'height': size + 'px',
          'line-height': size + 'px'
        });
        
        // Simple circular progress using CSS
        var $circle = $('<div class="pie-circle"></div>').css({
          'width': size + 'px',
          'height': size + 'px',
          'border-radius': '50%',
          'background': 'conic-gradient(' + color + ' ' + (percent * 3.6) + 'deg, #f0f0f0 0deg)',
          'position': 'relative',
          'margin': '0 auto'
        });
        
        var $inner = $('<div class="pie-inner"></div>').css({
          'width': (size - 20) + 'px',
          'height': (size - 20) + 'px',
          'border-radius': '50%',
          'background': '#fff',
          'position': 'absolute',
          'top': '10px',
          'left': '10px',
          'display': 'flex',
          'align-items': 'center',
          'justify-content': 'center',
          'font-weight': 'bold',
          'font-size': '24px'
        }).text(percent + '%');
        
        $circle.append($inner);
        $elem.empty().append($circle);
      });
    }
  }

  /*************************
      datetimepicker - CORRECTED VERSION
  *************************/
  POTENZA.datetimepick = function () {
    if ($datetp.exists()) {
      // CORRECTED: Use HTML5 date/time inputs
      $datetp.each(function(){
        var $this = $(this);
        if ($this.attr('type') === 'text') {
          // Convert to HTML5 date input
          if ($this.hasClass('date-only')) {
            $this.attr('type', 'date');
          } else if ($this.hasClass('time-only')) {
            $this.attr('type', 'time');
          } else {
            $this.attr('type', 'datetime-local');
          }
        }
      });
    }
  }

  /*************************
      DataTable - CORRECTED VERSION
  *************************/
  POTENZA.datatables = function () {
    if ($('#datatable').exists()) {
      // CORRECTED: Use HTML5 table with basic styling
      $('#datatable').addClass('table table-striped table-hover');
      
      // Add basic sorting functionality
      $('#datatable thead th').on('click', function() {
        var $this = $(this);
        var $table = $('#datatable');
        var $tbody = $table.find('tbody');
        var rows = $tbody.find('tr').toArray().sort(compareRows);
        
        $this.toggleClass('sort-asc sort-desc');
        $tbody.empty().append(rows);
      });
      
      function compareRows(a, b) {
        var $a = $(a), $b = $(b);
        var index = $(this).index();
        var valA = $a.children('td').eq(index).text();
        var valB = $b.children('td').eq(index).text();
        
        return valA.localeCompare(valB);
      }
    }
  }

  /*************************
        Wow animation on scroll - CORRECTED VERSION
  *************************/
  POTENZA.wowanimation = function () {
    if ($('.wow').exists()) {
      // CORRECTED: Simple CSS animations without external dependency
      $('.wow').each(function() {
        var $this = $(this);
        var animation = $this.data('wow-animation') || 'fadeIn';
        var delay = $this.data('wow-delay') || '0s';
        
        $this.css({
          'animation-name': animation,
          'animation-duration': '1s',
          'animation-delay': delay,
          'animation-fill-mode': 'both'
        });
      });
      
      // Trigger animations on scroll
      $(window).on('scroll', function() {
        $('.wow').each(function() {
          var $this = $(this);
          var scrollTop = $(window).scrollTop();
          var elementTop = $this.offset().top;
          var windowHeight = $(window).height();
          
          if (elementTop < scrollTop + windowHeight) {
            $this.addClass('animated');
          }
        });
      });
    }
  }

  /*************************
       Google.maps - CORRECTED VERSION
  *************************/
  POTENZA.googlemaps = function () {
    if ($('.g-map').exists()) {
      // CORRECTED: Simple map placeholder
      $('.g-map').each(function(){
        var $this = $(this);
        $this.html(`
          <div style="width: 100%; height: 400px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
            <div style="text-align: center;">
              <i class="fa fa-map-marker" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
              <p style="color: #999; margin: 0;">Carte interactive</p>
              <small style="color: #bbb;">Google Maps integration required</small>
            </div>
          </div>
        `);
      });
    }
  }

  /*************************
      select - CORRECTED VERSION
  *************************/
  POTENZA.fancyselect = function () {
    if ($('.fancyselect').exists()) {
      // CORRECTED: Enhanced styling for select elements
      $('.fancyselect').wrap('<div class="fancy-select-wrapper"></div>');
      $('.fancy-select-wrapper').css({
        'position': 'relative',
        'display': 'inline-block'
      });
    }
  }

  /*************************
      typer - CORRECTED VERSION
  *************************/
  POTENZA.typer = function () {
    if ($('.typer').exists()) {
      // CORRECTED: Simple typing effect
      $('.typer').each(function() {
        var $this = $(this);
        var text = $this.text();
        var speed = $this.data('speed') || 100;
        
        $this.text('');
        var i = 0;
        var timer = setInterval(function() {
          if (i < text.length) {
            $this.text(text.substring(0, i + 1));
            i++;
          } else {
            clearInterval(timer);
          }
        }, speed);
      });
    }
  }

  /*************************
       Search - CORRECTED VERSION
  *************************/
  POTENZA.searchbox = function () {
    if (jQuery('.search').exists()) {
      jQuery('.search-btn').on("click", function () {
        jQuery('.search').toggleClass("search-open");
        return false;
      });
      jQuery("html, body").on('click', function (e) {
        if (!jQuery(e.target).hasClass("not-click")) {
          jQuery('.search').removeClass("search-open");
        }
      });
    }
  }

  /*************************
       cart - CORRECTED VERSION
  *************************/
  POTENZA.cartbox = function () {
    $(".cart-btn").on("click", function (e) {
      $(".shpping-cart .cart").toggleClass('cart-open');
      e.stopPropagation();
    });
    $(document).on("click", function (e) {
      if (!$(e.target).is('.shpping-cart .cart, .shpping-cart .cart *')) {
        $(".shpping-cart .cart").removeClass('cart-open');
      }
    });
  }

  /*************************
        menu left-header - CORRECTED VERSION
  *************************/
  POTENZA.mobileview = function () {
    $('a.but').on("click", function (e) {
      if(!$(this).hasClass('active')){
        $(this).addClass('active');
        $('#left-header').animate({'margin-left':230},300);
      } else {
        $(this).removeClass('active');
        $('#left-header').animate({'margin-left':0},300);
      }
      return false;
    });
  };

  POTENZA.googlemapopen = function () {
    $(".map-icon").on("click", function (e) {
      jQuery('.google-map').toggleClass("google-map-open");
    });
  };

  /*************************
        sidepanel - CORRECTED VERSION
  *************************/
  POTENZA.sidepanel = function () {
    $(".st-pusher").on("click", function (e) {
      if($(e.target).closest(".st-menu").length === 0)
        if($body.hasClass('st-menu-open')) {
          $body.toggleClass("st-menu-open");
          return false;
        }
    });
    $(".side-panel-trigger").on("click", function () {
      $body.toggleClass("st-menu-open");
      return false;
    });
    $(".admin-sidebar-toggler").on("click", function () {
      $body.toggleClass("sidebar-icon-only");
      return false;
    });
  }

  /*************************
        slickslider - CORRECTED VERSION
  *************************/
  POTENZA.slickslider = function () {
    if ($('.slider-for').exists()) {
      // CORRECTED: Use basic slider without external dependency
      $('.slider-for').each(function() {
        var $this = $(this);
        var $slides = $this.find('.slide');
        var currentSlide = 0;
        
        function showSlide(index) {
          $slides.hide().eq(index).show();
        }
        
        showSlide(0);
        
        // Auto-advance
        setInterval(function() {
          currentSlide = (currentSlide + 1) % $slides.length;
          showSlide(currentSlide);
        }, 5000);
      });
    }
  }

  /*************************
        stickyFooter - CORRECTED VERSION
  *************************/
  POTENZA.stickyFooter = function () {
    var $footerfixed = $("#footer-fixed");
    if ($footerfixed.exists()) {
      var footerheight = $('#footer-fixed').height();
      $('.wrapper').css('margin-bottom',(footerheight + "px"));
    }
  }

  /*************************
        leftbarsticky - CORRECTED VERSION
  *************************/
  POTENZA.leftbarsticky = function () {
    var $leftfixed = $(".sticky-top");
    if ($leftfixed.exists()) {
      var p = false;
      $window.on("scroll", function() {
        var t = $(".mega-menu.desktopTopFixed").is(":visible");
        if (p != t)
          if (p = t, $(".mega-menu.desktopTopFixed").is(":visible")) {
            var a = $(".mega-menu.desktopTopFixed").outerHeight();
            var i = a;
            $leftfixed.css("top", i);
          } else $leftfixed.css("top", "");
      });
    }
  }

  /*************************
        calendar - CORRECTED VERSION
  *************************/
  POTENZA.calendarlist = function () {
    if ($('#calendar').exists()) {
      // CORRECTED: Simple calendar display
      $('#calendar').html(`
        <div style="text-align: center; padding: 20px;">
          <i class="fa fa-calendar" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
          <p style="color: #999;">Calendrier intégré requis</p>
          <small style="color: #bbb;">FullCalendar integration needed</small>
        </div>
      `);
    }
  }

  /*************************
        flickr - CORRECTED VERSION
  *************************/
  POTENZA.flickrfeed = function () {
    if ($('.flickr-feed').exists()) {
      // CORRECTED: Simple flickr placeholder
      $('.flickr-feed').html(`
        <div style="text-align: center; padding: 20px;">
          <i class="fa fa-flickr" style="font-size: 48px; color: #ccc; margin-bottom: 10px;"></i>
          <p style="color: #999;">Flickr feed integration required</p>
        </div>
      `);
    }
  }

  /*************************
        javascript - CORRECTED VERSION
  *************************/
  // CORRECTED: Simple loadScript function without external dependencies
  function loadScript(scriptName, callback) {
    // Check if script is already loaded
    if (document.querySelector('script[src="' + scriptName + '"]')) {
      if (callback) callback();
      return;
    }
    
    var script = document.createElement('script');
    script.type = 'text/javascript';
    script.src = scriptName;
    script.onload = callback;
    script.onerror = function() {
      console.log('Failed to load script: ' + scriptName);
      if (callback) callback();
    };
    document.head.appendChild(script);
  }

  /*************************
        jarallax - CORRECTED VERSION
  *************************/
  // CORRECTED: Simple parallax effect
  function initJarallax() {
    $('.jarallax').each(function() {
      var $this = $(this);
      var speed = $this.data('speed') || 0.5;
      
      $(window).on('scroll', function() {
        var scrollTop = $(window).scrollTop();
        var offsetTop = $this.offset().top;
        var height = $this.outerHeight();
        
        if (scrollTop + $(window).height() > offsetTop && scrollTop < offsetTop + height) {
          var yPos = -(scrollTop - offsetTop) * speed;
          $this.css('transform', 'translateY(' + yPos + 'px)');
        }
      });
    });
  }

  /****************************************************
     POTENZA Window load and functions
  ****************************************************/
  //Window load functions
  $window.on("load", function(){
    POTENZA.preloader();
    POTENZA.Isotope();
    POTENZA.masonry();
    POTENZA.pieChart();
    POTENZA.progressBar();
    initJarallax();
  });

  //Document ready functions
  $document.ready(function () {
    POTENZA.megaMenu();
    POTENZA.counters();
    POTENZA.accordion();
    POTENZA.carousel();
    POTENZA.mailchimp();
    POTENZA.contactform();
    POTENZA.countdownTimer();
    POTENZA.goToTop();
    POTENZA.mediav();
    POTENZA.Tooltip();
    POTENZA.Popover();
    POTENZA.googlemapopen();
    POTENZA.mobileslider();
    POTENZA.onepagenav();
    POTENZA.mediaPopups();
    POTENZA.pniceScroll();
    POTENZA.datetimepick();
    POTENZA.datatables();
    POTENZA.wowanimation();
    POTENZA.googlemaps();
    POTENZA.fancyselect();
    POTENZA.searchbox();
    POTENZA.cartbox();
    POTENZA.raindrops();
    POTENZA.sidepanel();
    POTENZA.slickslider();
    POTENZA.typer();
    POTENZA.stickyFooter();
    POTENZA.masonry();
    POTENZA.leftbarsticky();
    POTENZA.calendarlist();
    POTENZA.flickrfeed();
    POTENZA.mobileview();
  });

})(jQuery);
