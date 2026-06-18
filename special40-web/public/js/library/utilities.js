/**
 * Purpose : retrieve the value of a query parameter from the URL
 * @param name
 * @returns {string|null}
 */
function getURLQueryParameter(name) {
    const results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(window.location.href);
    if (results == null) {
        return null;
    } else {
        return decodeURI(results[1]) || null;
    }
}

/**
 * Purpose : update the value of a query parameter in the URL
 * @param key
 * @param value
 * @param url - optional, if not provided, the current URL is used
 */
function setURLQueryParameter(key, value, url = "") {
    if (url === "") {
        url = new URL(window.location.href);
    }
    let params = new URLSearchParams(url.search.slice(1));
    params.set(key, value);
    url.search = params.toString();
    const newURL = url.toString();
    window.history.pushState({}, null, newURL);
}

/**
 * Purpose : remove a query parameter from the URL
 * @param key
 * @param url
 */
function removeURLQueryParameter(key, url = "") {
    if (url === "") {
        url = new URL(window.location.href);
    }
    let params = new URLSearchParams(url.search.slice(1));
    params.delete(key);
    url.search = params.toString();
    const newURL = url.toString();
    window.history.pushState({}, null, nurl);
}

/**
 * Purpose : check if a string is a valid JSON
 * @param data
 * @returns {boolean}
 */
function isJSON(data) {
    try {
        JSON.parse(data)
        return true;
    } catch (e) {
        return false;
    }
}


/**
 * Purpose : Check if an element has a specific attribute
 * @param elem
 * @param attribute
 * @returns {boolean}
 */
function hasAttr(elem, attribute) {
    const attr = $(elem).attr(attribute);
    return typeof attr !== 'undefined' && attr !== false;
}


/**
 * Extracts the value from the element based on its type.
 * @param {object} elem - The jQuery object representing the element.
 * @returns {string|null} - The extracted value or null if not applicable.
 */
function getValueFromElement(elem) {
    if (elem.is(':radio')) {
        return $('input[name=' + elem.attr('name') + ']:checked').val();
    } else if (elem.is(':checkbox')) {
        return elem.is(':checked') ? elem.val() : '';
    } else if (elem.is('selector')) {
        return elem.value();
    } else if (elem.is('textarea') || elem.is('input') || elem.is('select')) {
        return elem.val();
    } else if (elem.is('button') || elem.is('a') || elem.is('span') || elem.is('div')) {
        return elem.text();
    }
    return null;
}


/**
 * Sets the value to the element based on its type.
 * @param {object} elem - The jQuery object representing the element.
 * @param {string} value - The value to set.
 */
function setValueToElement(elem, value) {
    if (elem.is(':radio')) {
        $('input[name=' + elem.attr('name') + '][value=' + value + ']').prop('checked', true);
    } else if (elem.is(':checkbox')) {
        elem.prop('checked', value);
    } else if (elem.is('selector')) {
        elem.value(value);
    } else if (elem.is('textarea') || elem.is('input') || elem.is('select')) {
        elem.val(value);
    } else if (elem.is('img')) {
        elem.attr('src', value);
    } else {
        elem.html(value);
    }
}


function parseBoolean(value) {
    if (typeof value === 'string') {
        value = value.trim().toLowerCase();
        if (value === 'true' || value === '1') {
            return true;
        } else if (value === 'false' || value === '0') {
            return false;
        }
    }
    return Boolean(value);
}
function refreshPageArea(areaSelector, callback = "") {
    console.log("areaSelector", areaSelector);
    $(areaSelector).load(location.href + " " + areaSelector + " > *", function () {
        console.log("areaSelector_1", areaSelector);
        if (callback !== "") {
            callback();
        }
    });
}

/**
 * Shows the modal with the specified options.
 * The options object should contain the following properties:
 * - element: Element on which event triggered.
 * - target: The target element to show the modal.
 * - introClass: The class to add to the modal element, default is popupIntro.
 * - bodyIntro: Whether to add the bodyIntro class to the body, default is false.
 * - initData: An object containing the initial data to populate the modal.
 * - speed: The speed of the animation, in milliseconds. Default is 500.
 * - callback: A callback function to execute after showing the modal.
 * @param options
 */
function showModal(options) {
    initializeModelData(options.target, options.initData);
    options.target.addClass(options.introClass || 'popupIntro');
    if (options.bodyIntro !== undefined && options.bodyIntro !== '' && options.bodyIntro === true) {
        $('body').addClass('bodyIntro');
    }
    if (options.callback) {
        options.callback(options.element, options.target);
    }
}
/*
    * Hides the modal with the specified options.
    * The options object should contain the following properties:
    * - element: Element on which event triggered.
    * - target: The target element to hide the modal.
    * - introClass: The class to remove from the modal element, default is popupIntro.
    * - bodyIntro: Whether to remove the bodyIntro class from the body, default is false.
    * - speed: The speed of the animation, in milliseconds. Default is 500.
    * - callback: A callback function to execute after hiding the modal.
 */

function hideModal(options) {
    options.target.removeClass(options.introClass || 'popupIntro');
    if (options.bodyIntro !== undefined && options.bodyIntro !== '' && options.bodyIntro === true) {
        $('body').removeClass('bodyIntro');
    }
    if (options.callback) {
        options.callback(options.element, options.target);
    }
}


function initializeModelData(targetElem, initData) {
    let elem = targetElem;
    $.each(initData, function (key, value) {
        let elem = targetElem.find(`[modal_data='${key}']`);
        if (elem && elem.length > 0) {
            if (key === "item_id") {
                elem.attr('item_id', value);
            } else {
                setValueToElement(elem, value);
            }
        }
    });
}
