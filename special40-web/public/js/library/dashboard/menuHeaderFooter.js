// Set header height as a CSS variable
const header = $('.header');
if (header.length > 0) {
    const headerHeight = header.outerHeight(true) + 'px';
    $(document.documentElement).css('--headerHeight', headerHeight);
}

// Highlight the active menu item based on the current path
$(document).ready(function () {
    const path = window.location.pathname;
    $(".menuList").each(function () {
        if ($(this).attr('href') === path) {
            $(this).addClass("activeMenu");
        }
    });
});

// Handle the go back button functionality
$(document).on('click', '[page_go_back_button]', function (e) {
    e.preventDefault();
    if (window.history.length > 1) {
        window.history.back();
    } else {
        window.close();
    }
});
$(function() {
    $('.sideBar').hover(function() {
        // Mouseenter: Show the sidebar navigation and disable body scrolling
        $(".sideBarNavigation").addClass("sideBarNavigationIntro");
        $('body').on('scroll touchmove mousewheel', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });
    }, function() {
        // Mouseleave: Check conditions and slide up the submenu
        if (!$('.sideBarNavigation').hasClass("sideBarNavigationIntro")) {
            $(".subMenu").slideUp(200);
        }
    });

    $('.menuIcon').click(function() {
        // Toggle sidebar navigation and menu icon intro classes
        $(".sideBarNavigation").toggleClass("sideBarNavigationIntro");
        $(".menuIcon").toggleClass("menuIconIntro");
        $('body').on('scroll touchmove mousewheel', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });
    });

    $(".menuCloseBg").on('click mouseover', function(e) {
        // Close sidebar navigation and enable body scrolling
        e.preventDefault();
        e.stopImmediatePropagation();
        $('.sideBarNavigation').removeClass("sideBarNavigationIntro");
        $(".menuIcon").removeClass("menuIconIntro");
        $(".subMenu").slideUp(200);
        $('body').off('scroll touchmove mousewheel');
    });

    $(".menuLink").on("click", function(e) {
        // Toggle submenu on menu link click
        let subMenu = $(this).closest(".menuList").find(".subMenu");
        if (subMenu.length > 0) {
            $(".subMenu").not(subMenu).slideUp(200); // Close other submenus
            subMenu.slideToggle(200); // Toggle current submenu
            e.preventDefault();
        }
    });
});


/* function for hiding showing on scroll*/
var prevScrollpos = window.pageYOffset;
$(window).on("scroll", function () {
    dashboardMainIntro();
});

function dashboardMainIntro() {
    let main = $(".dashboardMainContainer");
    let currentScrollPos = window.pageYOffset;
    if (currentScrollPos <= 0) {
        main.removeClass("dashboardMainContainerIntro");
        main.removeClass("dashboardScrollIntro");
    } else if (currentScrollPos <= 500) {
        main.addClass("dashboardMainContainerIntro");
    } else if (currentScrollPos >= 500 && currentScrollPos <= 550) {
        main.addClass("dashboardScrollIntro");

    } else if (prevScrollpos >= currentScrollPos) {
        main.removeClass("dashboardScrollIntro");
    } else {
        main.addClass("dashboardMainContainerIntro");
        main.addClass("dashboardScrollIntro");
    }
    prevScrollpos = currentScrollPos;
}
// Handle scroll events for showing/hiding elements
/*let prevScrollPosition = window.pageYOffset;

$(window).on("scroll", function () {
    menuShowHideOnScroll();
    showHidePagination();
    headerScrollIntro();
});

// Show/hide pagination based on scroll position
function showHidePagination() {
    const pagination = $(".paginationFooter");
    const currentScrollPosition = window.pageYOffset;
    if (currentScrollPosition <= 100) {
        pagination.removeClass("paginationFooterIntro");
    } else {
        pagination.addClass("paginationFooterIntro");
    }
    prevScrollPosition = currentScrollPosition;
}

// Add/remove header intro class based on scroll position
function headerScrollIntro() {
    const header = $(".headerSection");
    const currentScrollPosition = window.pageYOffset;
    if (currentScrollPosition <= 15) {
        header.removeClass("headerIntro");
    } else {
        header.addClass("headerIntro");
    }
    prevScrollPosition = currentScrollPosition;
}
*/

// Show/hide menu based on scroll direction
function menuShowHideOnScroll() {
    const currentScrollPosition = window.pageYOffset;
    if (currentScrollPosition <= 100) {
        $(".scrollTop").removeClass("scrollTopIntro");
        $(".scrollBottom").removeClass("scrollBottomIntro");
        $("header .menu").addClass("menuScrollintro");
    } else if (prevScrollPosition >= currentScrollPosition) {
        $(".scrollTop").removeClass("scrollTopIntro");
        $(".scrollBottom").removeClass("scrollBottomIntro");
        $(".header .menu").removeClass("menuScrollintro");
    } else {
        $(".scrollTop").addClass("scrollTopIntro");
        $(".scrollBottom").addClass("scrollBottomIntro");
        $(".header .menu").addClass("menuScrollintro");
    }
    prevScrollPosition = currentScrollPosition;
}
