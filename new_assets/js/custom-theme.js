(function ($) { 
     
  $(document).ready(function () {
    // Get current page URL
    var currentUrl = window.location.href;
    // Loop through all sidebar links
    $(".mobile-list-menu li a").each(function () {
      const $li = $(this).closest("li");

      // Check if current URL matches the link
      if (this.href === currentUrl || currentUrl.startsWith(this.href)) {
        // Remove active class from all, then add to the current one
        $(".mobile-list-menu li").removeClass("active");
        $li.addClass("active");
      }
    });

    // ===== Accessibility Menu (Font & Theme) =====
    $(".menu-accessibility a").on("click", function (e) {
      const clickedClass = $(this).attr("class")?.split(" ")[0] || "";

      if (
        clickedClass.startsWith("font-") ||
        clickedClass.startsWith("theme-")
      ) {
        e.preventDefault();
        $(".menu-accessibility a").removeClass("active");
        $(this).addClass("active");
      }

      // Theme toggle
      if (clickedClass.startsWith("theme-")) {
        $("body").removeClass("theme-dark theme-light").addClass(clickedClass);
        localStorage.setItem("themeClass", clickedClass);
         am5.registry.rootElements.forEach(function(root) {
        applyThemeToChart(root);
        });
      }

      // Font size controls
      if (clickedClass === "font-increase" && currentFontSize < maxFontSize) {
        currentFontSize += step;
        applyFontSize();
      }

      if (clickedClass === "font-decrease" && currentFontSize > minFontSize) {
        currentFontSize -= step;
        applyFontSize();
      }

      if (clickedClass === "font-reset") {
        currentFontSize = 15;
        resetFontSize();
      }
    });

    // Show accessibility panel
    $("#accessbility-mobile").on("click", function () {
      $(".accessbility-mobile-card").addClass("show");
    });

    // Close accessibility panel
    $(".mobile-close-dailouge").on("click", function () {
      $(".accessbility-mobile-card").removeClass("show");
    });

    // Optional: Click outside to close
    $(document).on("click", function (e) {
      if (
        !$(e.target).closest(".accessbility-mobile-card").length &&
        !$(e.target).closest("#accessbility-mobile").length
      ) {
        $(".accessbility-mobile-card").removeClass("show");
      }
    });

    // ===== Apply Preferences on Load =====
    applyPreferences();
  });

  function adjustLayout() {
    var headerHeight = $(".header-sticky").outerHeight();
    // $("body").css("padding-top", headerHeight + "px");
    var windowHeight = $(window).height();
    var contentHeight = $("body").outerHeight();

    if (contentHeight + headerHeight < windowHeight) {
      $("body").css("min-height", windowHeight - headerHeight + "px");
    }
  }
  // Sticky Header on Scroll
  $(window).on("scroll", function () {
    if ($(window).scrollTop() > 100) {
      $(".header-sticky").addClass("sticky");
    } else {
      $(".header-sticky").removeClass("sticky");
    }
  });
  adjustLayout();

  $(window).on("resize", adjustLayout);

  // ===== Font Size Utility =====
  let currentFontSize = 15;
  const step = 2;
  const minFontSize = 10;
  const maxFontSize = 18;

  const targetTags = `
    body, h3, h4, h5, h6, p, span, table, th, td,
    .form-control, select, input, textarea,
    button, .btn, a,
    .monitoring-list-view .table.table-bordered tbody tr td
  `;

  function applyFontSize() {
    $("#global-font-style").remove();
    const styleTag = `
      <style id="global-font-style">
        ${targetTags} {
          font-size: ${currentFontSize}px !important;
        }
      </style>
    `;
    $("head").append(styleTag);
    localStorage.setItem("fontSizePx", currentFontSize);
  }

  function resetFontSize() {
    $("#global-font-style").remove();
    localStorage.removeItem("fontSizePx");
  }

  function applyPreferences() {
    const themeClass = localStorage.getItem("themeClass");
    const langClass = localStorage.getItem("langClass");
    const savedFontSize = localStorage.getItem("fontSizePx");

    if (themeClass) $("body").addClass(themeClass);
    if (langClass) $("body").addClass(langClass);
    if (savedFontSize) {
      currentFontSize = parseInt(savedFontSize, 10);
      applyFontSize();
    }
  }

  
  $("#marqueeContainer").hover(
    function () {
      // mouse enter → stop
      $("#marqueeText").removeClass("running");
    },
    function () {
      // mouse leave → run
      $("#marqueeText").addClass("running");
    }
  );
})(jQuery);
