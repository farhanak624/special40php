/* function for sliding cards*/


function enableTouchScrollOnSideScrollCards(wrapperId, cardClass) {
    const wrapper = document.getElementById(wrapperId);
    if (!wrapper) return;

    let touchStartX = 0;
    let touchEndX = 0;

    wrapper.addEventListener('touchstart', function (e) {
        touchStartX = e.changedTouches[0].screenX;
    }, false);

    wrapper.addEventListener('touchend', function (e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, false);

    function handleSwipe() {
        const swipeThreshold = 50; // Minimum px to consider as swipe

        if (touchEndX < touchStartX - swipeThreshold) {
            // Swipe left → Next card
            sideScrollCards(wrapperId, cardClass, 'next', 1);
        }

        if (touchEndX > touchStartX + swipeThreshold) {
            // Swipe right → Previous card
            sideScrollCards(wrapperId, cardClass, 'prev', 1);
        }
    }
}

function sideScrollCards(elementWrapperId, cardClass, direction, increment = 1, animationFunction) {
    // Maintain a slide index without polluting global window
    if (!sideScrollCards.slideIndices) {
        sideScrollCards.slideIndices = {};
    }

    const slideIndexKey = elementWrapperId + 'Index';
    sideScrollCards.slideIndices[slideIndexKey] = sideScrollCards.slideIndices[slideIndexKey] || 0;


    const wrapper = document.getElementById(elementWrapperId);
    if (!wrapper) return;
    wrapper.style.transition = 'transform 0.6s ease';
    const cards = wrapper.querySelectorAll(`.${cardClass}`);
    if (!cards.length) return;

    const firstCard = cards[0];
    const totalCards = cards.length;
    const cardWidth = firstCard.offsetWidth;
    const cardStyle = window.getComputedStyle(firstCard);
    const wrapperStyle = window.getComputedStyle(wrapper);

    const cardOuterWidth = cardWidth + parseFloat(cardStyle.marginLeft) + parseFloat(cardStyle.marginRight);
    const wrapperInnerWidth = wrapper.offsetWidth -
        (parseFloat(wrapperStyle.paddingLeft) + parseFloat(wrapperStyle.paddingRight));
    const totalWidth = cardOuterWidth * totalCards;

    let index = sideScrollCards.slideIndices[slideIndexKey];

    if (direction === 'prev') {
        console.log(index, increment, totalCards);
        if (index === totalCards) {
            index = totalCards - 1; // Prevent going out of bounds
        }
        index = Math.max(0, index - increment);
    } else if (direction === 'next') {
        index = Math.min(totalCards, index + increment);
    }

    let distance = index * cardOuterWidth;

    // Edge cases handling
    if (distance > ((totalWidth - wrapperInnerWidth) + (cardOuterWidth * increment))) {
        index = 0;
        distance = 0;
    } else if (distance > (totalWidth - wrapperInnerWidth)) {
        distance = totalWidth - wrapperInnerWidth;
        index = totalCards;
    }

    sideScrollCards.slideIndices[slideIndexKey] = index;

    if (typeof animationFunction === 'function') {
        animationFunction(wrapper,cards[index-1], distance);
    }else{
        wrapper.style.transform = `translateX(${-distance}px)`;
    }

    console.log('Current slide index:', index);
}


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
    tabBarWrapper.css("left", +scrollValue + '%');
    const tabContainers = $(parentContainer + ' .tabBarSlide');
    tabContainers.css("height", '0');
    tabContainers.css("opacity", '0');
    const activeTabContainer = $(parentContainer + ' .tabBarSlide:nth-child(' + (parseInt(index) + 1) + ')');
    activeTabContainer.css("height", 'auto');
    activeTabContainer.css("opacity", '1');
}