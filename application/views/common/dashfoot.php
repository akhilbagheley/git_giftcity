 
<script src="<?= base_url('assets/public/js/jquery.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/metisMenu.min.js'); ?>"></script>

<script src="<?= base_url('assets/public/js/simplebar.min.js'); ?>"></script>
<script src="<?= base_url('assets/public/js/waves.min.js'); ?>"></script>

<!-- apexcharts -->
<script src="<?= base_url('assets/public/js/apexcharts.min.js'); ?>"></script>

<script src="<?= base_url('assets/public/js/dashboard.init.js'); ?>"></script>

<!-- sweet alert -->
<script src="<?= base_url('assets/public/js/sweetalert2.min.js'); ?>"></script>

<!-- dropify -->
<script src="<?= base_url('assets/public/js/dropify.min.js'); ?>"></script>

<!-- timedropper -->
<script src="<?= base_url('assets/public/js/timedropper.js'); ?>"></script>

<script src="<?= base_url('assets/public/js/bootstrap-datepicker.min.js'); ?>"></script>

<script src="<?= base_url('assets/public/js/app.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/select2.min.js'); ?>"></script>
<script src="<?= base_url('new_assets/js/custom-theme.js'); ?>"></script> 
<script>
     $(document).ready(function() {
      $(".hamburger-menu.navbar-list > li:not(.dropdown) > a").on("click", function () {
        $(".hamburger-menu .navbar-list a").removeClass("active");
        $(".hamburger-submenu li a").removeClass("active");
        $(".hamburger-menu .dropdown").removeClass("open");
        $(".hamburger-submenu").slideUp();
        $(this).addClass("active");
    });

    $(".hamburger-menu .dropdown > a").on("click", function () {
        var $dropdown = $(this).parent();
        if ($dropdown.hasClass("open")) {
            $dropdown.removeClass("open");
            $dropdown.find(".hamburger-submenu").slideUp();
        } else {
            $(".hamburger-menu .dropdown").removeClass("open");
            $(".hamburger-submenu").slideUp();
            $dropdown.addClass("open");
            $dropdown.find(".hamburger-submenu").slideDown();
            $(".hamburger-menu.navbar-list > li:not(.dropdown) > a").removeClass("active");
            $(".hamburger-submenu li a").removeClass("active");
        }
    });

    $(".hamburger-submenu li a").on("click", function () {
        $(".hamburger-menu.navbar-list a").removeClass("active");
        $(".hamburger-submenu li a").removeClass("active");
        $(this).addClass("active");
    });
    $("#hamburgerMenuBtn").on("click", function() {
        $("#mobileSideBarNavigation").show();
    });
    $(".sidebar-close-btn").on("click", function () {
        $("#mobileSideBarNavigation").hide();
    });
     // For More Dropdown
     $('.dropdown-submenu > .dropdown-toggle').on("click", function(e) {
       e.preventDefault();
       e.stopPropagation();

       var $submenu = $(this).next('.dropdown-menu');
       if ($submenu.length) {
         $submenu.toggleClass('show');
       }
     });

     $('#recentActivityBtn').click(function() {
       $('#activityBox').addClass('show');
     });

     $('#closeBtn').click(function() {
       $('#activityBox').removeClass('show');
     });
   });
  </script>
<script>
$(document).ready(function () {
  if (window.innerWidth <= 991) {
    $('.multiselect-container .multiselect-option').on('click', function (e) { 
      if (!$(e.target).is('input[type="checkbox"]')) {
        e.stopImmediatePropagation();
        e.preventDefault();
      }
    });
  }
});
</script>
<!-- ✅ PullToRefresh.js must come BEFORE your script that uses it -->
  <script>
  let touchStartY = 0;
  let touchEndY = 0;
  let pulling = false;

  $(document).on('touchstart', function (e) {
    if ($(window).scrollTop() === 0) {
      touchStartY = e.originalEvent.touches[0].clientY;
      pulling = true;
    }
  });

  $(document).on('touchmove', function (e) {
    if (!pulling) return;
    touchEndY = e.originalEvent.touches[0].clientY;

    if (touchEndY - touchStartY > 340) {
      pulling = false;

      // ✅ Show loader
      $('#mobile-page-loader').show();

      // ✅ Refresh the page after a brief delay
      setTimeout(() => {
        location.reload();
      }, 500);
    }
  });

  $(document).on('touchend', function () {
    pulling = false;
  });

  // ✅ Hide loader after page load
  $(window).on('load', function () {
    $('#mobile-page-loader').hide();
  });
</script>

<script>
  $(document).ready(function() { 

    if (window.innerWidth <= 991.98) {
    $('a[target="_blank"]').removeAttr('target');
  }
  
     var menuMap = {
       'more-menu-btn': 'more-menu-list',
       'report-menu-tab': 'report-menu-list',
       'projectPlan-menu-tab': 'projectPlan-menu-list',
       'master-menu-tab': 'master-menu-list',
       'invoice-menu-tab': 'invoice-menu-list',
       'inspection-menu-tab': 'inspection-menu-list',
       'demand-menu-tab': 'demand-menu-list',
       'dashboard-menu-tab': 'dashboard-menu-list',
      'fieldTesting-menu-tab': 'fieldTesting-menu-list',
     };

     // Add click listeners dynamically
     $.each(menuMap, function(tabId, menuId) {
       $('#' + tabId).on('click', function(e) {
         e.stopPropagation();
         $('#' + menuId).toggleClass('show');
       });
     });

     // Close buttons remove 'show' class from all menus
     $('.close-bt-menu').on('click', function(e) {
       e.stopPropagation();
       $.each(menuMap, function(_, menuId) {
         $('#' + menuId).removeClass('show');
       });
     });

     $(document).on('click', function() {
       $.each(menuMap, function(_, menuId) {
         $('#' + menuId).removeClass('show');
       });
     });

     // Prevent closing when clicking inside a menu
     $.each(menuMap, function(_, menuId) {
       $('#' + menuId).on('click', function(e) {
         e.stopPropagation();
       });
     });

    // Toggle submenus
    $('.project-plan-link').on('click', function(e) {
      e.preventDefault();
      e.stopPropagation();

      let $submenu = $(this).next('.sub-submenu');

      // Close other open submenus
      $('.sub-submenu').not($submenu).removeClass('open');

      // Toggle current
      $submenu.toggleClass('open');
    });

    // Click outside to close all
    $(document).on('click', function() {
      $('.more-menu-list').removeClass('show');
      $('.sub-submenu').removeClass('open');
    });
    // Show loader on any mobile menu link click
    $('.mobile-list-menu a').on('click', function() {
      var href = $(this).attr('href');

      // Show loader only if href is not 'javascript:void(0);' or '#'
      if (href && href !== 'javascript:void(0);' && href !== '#') {
        $('#mobile-page-loader').show();
      }
    });

  });
</script>

<script type="text/javascript">
  function loader(input = 1) {
    if (!input) {
      $("#page-loader").fadeOut("slow");
    } else {
      $("#page-loader").show();
    }
  }
</script>
<script>
  function isUrl(url) {
    var regexp = /(ftp|http|https):\/\/(\w+:{0,1}\w*@)?(\S+)(:[0-9]+)?(\/|\/([\w#!:.?+=&%@!\-\/]))?/
    return regexp.test(url);
  }

  function isEmailValid(email) {

    return /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email);
  }

  function leftTrim(element)

  {
    if (element)
      element.value = element.value.replace(/^\s+/, "");
  }

  function withoutspecialnumeric(e) {

    var t = e.which ? e.which : event.keyCode;
    return 64 < t && t < 91 || 96 < t && t < 123 || 32 == t || 8 == t || 46 == t

  }

  function onlynumeric(evt) {

    var theEvent = evt || window.event;
    // Handle paste
    if (theEvent.type === 'paste') {
      key = event.clipboardData.getData('text/plain');

    } else {

      // Handle key press
      var key = theEvent.keyCode || theEvent.which;
      key = String.fromCharCode(key);

    }

    // var regex = /[0-9]|\./;
    var regex = /[0-9]/;
    if (!regex.test(key)) {

      theEvent.returnValue = false;

      if (theEvent.preventDefault) theEvent.preventDefault();

    }

  }

  // Validation after 2 point from decimal

  // $('.numberdec').keypress(function(event) {
  $(document).on("keypress", ".numberdec", function() {
    //alert('test');
    var $this = $(this);
    if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
      ((event.which < 48 || event.which > 57) &&
        (event.which != 0 && event.which != 8))) {
      event.preventDefault();
    }

    var text = $(this).val();
    if ((event.which == 46) && (text.indexOf('.') == -1)) {
      setTimeout(function() {
        if ($this.val().substring($this.val().indexOf('.')).length > 3) {
          $this.val($this.val().substring(0, $this.val().indexOf('.') + 3));
        }
      }, 1);
    }

    if ((text.indexOf('.') != -1) &&
      (text.substring(text.indexOf('.')).length > 2) &&
      (event.which != 0 && event.which != 8) &&
      ($(this)[0].selectionStart >= text.length - 2)) {
      event.preventDefault();
    }
  });



  $('body').on('focus', ".input-daterange", function() {
    $(this).datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true
    });
  });


  $('.input-daterange').datepicker({
    format: 'dd-mm-yyyy',
    autoclose: true
  });

  $(".clear_btn").click(function() {
    location.reload(true);
  });
</script>