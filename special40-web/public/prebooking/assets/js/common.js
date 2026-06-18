$('.actionBtn').click(function () {
    $(".multiStepFormPopup").addClass("popupIntro");
  });
  $('.multiStepFormPopup .popupClose').click(function () {
    $(".multiStepFormPopup").removeClass("popupIntro");
  });

/* function for sliding cards*/
function sideScrollCards(elementWrapper, cardCalss, direction, increment, animationFunction) {
    increment = increment || 1;
    var slideIndex = elementWrapper + 'Index';
    window[slideIndex] = (typeof window[slideIndex] != 'undefined') ? window[slideIndex] : 0;
    var cardCalssList = document.getElementsByClassName(cardCalss);
    var firstCard = cardCalssList[0];
    var wrapperDiv = document.getElementById(elementWrapper);
    wrapperDiv.style.transition = 'transform 1s ease';
    var cardNos = cardCalssList.length;
    var cardWidth = firstCard.offsetWidth;
    var distanceToTransalte = 0;
    var wrapperWidth = wrapperDiv.offsetWidth;
    var cardStyle = firstCard.currentStyle || window.getComputedStyle(firstCard);
    var wrapperStyle = wrapperDiv.currentStyle || window.getComputedStyle(wrapperDiv);
    var cardOuterWidth = cardWidth + parseFloat(cardStyle.marginRight) + parseFloat(cardStyle.marginLeft);
    var wrapperInnerWidth = wrapperWidth - (parseFloat(wrapperStyle.paddingRight) + parseFloat(wrapperStyle.paddingLeft));
    var totalWidthOfCards = cardOuterWidth * cardNos;
    if (direction === 'prev') {
        window[slideIndex] = (window[slideIndex] > 0) ? window[slideIndex] - increment : 0;
    } else if (direction === 'next') {
        window[slideIndex] = (window[slideIndex] <= cardNos) ? window[slideIndex] + increment : 0;
    }
    console.log('fnindex : ' + window[slideIndex]);
    //window[slideIndex] = (window[slideIndex] > (cardNos - 1)) ? 0 : window[slideIndex];
    distanceToTransalte = window[slideIndex] * cardOuterWidth;
    if (distanceToTransalte > ((totalWidthOfCards - wrapperInnerWidth) + (cardOuterWidth * increment))) {
        window[slideIndex] = 0;
        distanceToTransalte = 0;
    } else if (distanceToTransalte > (totalWidthOfCards - wrapperInnerWidth)) {
        distanceToTransalte = totalWidthOfCards - wrapperInnerWidth;
        window[slideIndex] = cardNos;
    }
    distanceToTransalte = (distanceToTransalte === 0) ? 0 : '-' + distanceToTransalte;
    wrapperDiv.style.transform = 'translateX(' + distanceToTransalte + 'px)';
    if (animationFunction) {
        animationFunction();
    }
}

/*onScroll Hide Function*/
function menuShowHideOnScroll() {
    var currentScrollPos = window.pageYOffset;
    if (currentScrollPos <= 200) {
        $(".scrollTop").removeClass("scrollTopIntro");
        $(".scrollBottom").removeClass("scrollBottomIntro");
    } else if (prevScrollpos >= currentScrollPos) {
        $(".scrollTop").removeClass("scrollTopIntro");
        $(".scrollBottom").removeClass("scrollBottomIntro");
    } else {
        $(".scrollTop").addClass("scrollTopIntro");
        $(".scrollBottom").addClass("scrollBottomIntro");
    }
    prevScrollpos = currentScrollPos;
}
var prevScrollpos = window.pageYOffset;
$(window).on("scroll", function () {

    menuShowHideOnScroll();
});


/*Dropdown Function*/
$(document).ready(function () {
    $(document).on('click', ".dropBox", function (e) {
        e.preventDefault();
        $(".dropContent").slideUp(300);
        var dropButton = $(this);
        if (dropButton.find(".dropAdd").is(":hidden")) {
            dropButton.find(".dropRemove").hide();
            dropButton.find(".dropAdd").show();
        } else {
            $(".dropAdd").show();
            $(".dropRemove").hide();
            dropButton.closest(".dropList").find(".dropContent").slideDown(300);
            dropButton.find(".dropRemove").show();
            dropButton.find(".dropAdd").hide();
        }
    });
});

function tabBar(parentContainer, index, event) {
    event.preventDefault();
    $(parentContainer + ' .tabMenu').removeClass("activeTabMenu");
    const elem = $(event.target);
    elem.addClass("activeTabMenu");
    let scrollValue = parseInt(index) * 100;
    if (scrollValue > 0) {
        scrollValue = '-' + scrollValue;
    }
    const tabBarWrapper = $(parentContainer + " .tabBarWrapper");
    tabBarWrapper.css("transition", 'all .5s');
    tabBarWrapper.css("left", 'scrollValue + %');
    const tabContainers = $(parentContainer + ' .tabBarSlide');
    tabContainers.css("height", '0');
    tabContainers.css("display", 'none');
    const activeTabContainer = $(parentContainer + ' .tabBarSlide:nth-child(' + (parseInt(index) + 1) + ')');
    activeTabContainer.css("height", 'auto');
    activeTabContainer.css("display", 'flex');
}


$(document).ready(function () {
    $(".menuIcon").on('click', function (e) {
      e.preventDefault();
      $(".menuIcon").toggleClass("menuIconIntro");
      $(".navSection").toggleClass("navSectionIntro");
      $(".navSubMenu").slideUp(300);
      $("body").toggleClass("bodyIntro");
    });
    $(".sunMenuLink").on('click', function (e) {
        e.preventDefault();
        $(".navSubMenu").slideUp(300);
        $(".sunMenuLink").closest(".navMenu").find(".navSubMenu").slideToggle(300);
      });
});

$(document).ready(function () {
    $(".actionBtn").on("click", function (e) {
       $("body").toggleClass("bodyIntro");
       $("#mainContainer").toggleClass("mainContainerIntro");
       $("#popupFormSection").toggleClass("popupFormSectionIntro");
    });
    $(".popupClose,.popupCloseBtn").on("click", function (e) {
       $("body").removeClass("bodyIntro");
       $("#mainContainer").removeClass("mainContainerIntro");
       $("#popupFormSection").removeClass("popupFormSectionIntro");
    });
   
 });