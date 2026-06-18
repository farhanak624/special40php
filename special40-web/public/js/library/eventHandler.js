/**
 * This script is used to handle events and actions on the DOM.
 * <button click ="{action: add_class, target: #table, add_class: active, callback: textFunction, init_data: { key : value, key2 : value2 }}"
 *         mouseover="{action: toggle, target: #elem, animation: custom_animation, speed: 500}">
 *         Show Element
 *</button>
 *
 * The following actions are supported by default:
 * - toggle
 * - show
 * - hide
 * - add_class
 * - remove_class
 * - toggle_class
 * - attr
 * - remove_attr
 * - empty
 * - append
 * - prepend
 * - remove
 * - show_modal
 * - hide_modal
 * - ajax_action
 * Examples:
 * -- show_modal: {action: show_modal, target: #modal, init_data: { key : value, key2 : value2 }, body_intro: true, intro_class: classOtherThanPopupIntro, speed: 500}
 * -- hide_modal: {action: hide_modal, target: #modal, body_intro: true, intro_class: classOtherThanPopupIntro, speed: 500}
 * -- ajax_action: check public/assets/js/form/handler.js for more details, function handleAjaxRequest(elem,actionObj) is used to handle ajax requests
 * -- add_class: {action: add_class, target: #elem, add_class: active}
 * -- remove_class: {action: remove_class, target: #elem, remove_class: active}
 * -- toggle_class: {action: toggle_class, target: #elem, toggle_class: active}
 * -- attr: {action: attr, target: #elem, attr_name: disabled, attr_value: true}
 * -- remove_attr: {action: remove_attr, target: #elem, remove_attr: disabled}
 * -- empty: {action: empty, target: #elem}
 * -- append: {action: append, target: #elem, content: <p>Hello, World!</p>}
 * -- prepend: {action: prepend, target: #elem, content: <p>Hello, World!</p>}
 * -- remove: {action: remove, target: #elem}
 * -- show: {action: show, target: #elem, speed: 500,animation: fadeIn}
 * -- hide: {action: hide, target: #elem, speed: 500,animation: fadeOut}
 * -- toggle: {action: toggle, target: #elem, speed: 500}
 *
 *
 * Allowed animations are "fadein, fadeout, slideup, slidedown, slidetoggle, fadetoggle, toggle, show, hide".
 * If you want to use custom animation, you can define it in animationRegistry.
 * AnimationRegistry is an object that contains custom animations. Example:
 * animationRegistry['custom_animation'] = function(targetElem, actionObj) {
 *      targetElem.animate({ opacity: 'toggle' }, actionObj.speed || 500);
 * };
 *
 *
 *
 * Callback and pre_hook are optional. Use callbackRegistry and hookRegistry to define these.
 * Example:
 *  callbackRegistry['textFunction'] = function(elem, targetElem, event) {
 *      alert("Callback executed!");
 *  };
 *  hookRegistry['preHookExample'] = function(elem, targetElem, event) {
 *      console.log('Pre-hook executed');
 *  };
 *
 */

const availableEvents = ['click', 'mouseenter', 'mouseleave', 'change', 'focus', 'input', 'submit', 'blur', 'resize', 'scroll', 'drag', 'dragstart', 'dragend', 'dragover', 'dragenter', 'dragleave', 'drop', 'copy', 'cut', 'paste', 'touchstart', 'touchmove', 'touchend', 'touchcancel', 'keydown', 'keypress', 'keyup'];
const actionRegistry = {};
const animationRegistry = {};
const callbackRegistry = {};
const hookRegistry = {};

// Automatically bind events to elements with corresponding attributes
$.each(availableEvents, function (index, value) {
    $(document).on(value, `[${value}]`, function (e) {
        e.preventDefault();
        let elem = $(this);
        let eventType = e.type;
        domUpdate(eventType, elem, e);
    });
});

/**
 * Updates the DOM based on the event type and element attributes.
 * @param {string} eventType - The type of event that triggered the function.
 * @param {object} elem - The jQuery object representing the element that triggered the event.
 * @param {object} event - The original event object.
 * Don't use this function directly.
 */
function domUpdate(eventType, elem, event) {
    let actionAttr = elem.attr(eventType);
    if (actionAttr) {
        let actionObj = parseActionDetails(actionAttr);
        let delay = actionObj.delay ? parseInt(actionObj.delay) : 0;

        if (delay > 0) {
            setTimeout(function () {
                domAction(eventType, elem, actionObj, event);
            }, delay);
        } else {
            domAction(eventType, elem, actionObj, event);
        }
    }
}

/**
 * Performs the specified DOM action on the target element.
 * @param {string} eventType - The type of event that triggered the function.
 * @param {object} elem - The jQuery object representing the element that triggered the event.
 * @param {object} actionObj - An object containing the parsed action details.
 * @param {object} event - The original event object.
 * Don't use this function directly.
 */
function domAction(eventType, elem, actionObj, event) {
    let action = actionObj.action;
    let targetElem = $(actionObj.target) ? $(actionObj.target) : null;
    let callback = actionObj.callback ? callbackRegistry[actionObj.callback] : null;
    let animation = actionObj.animation ? animationRegistry[actionObj.animation] : null;
    let preHook = actionObj.pre_hook ? hookRegistry[actionObj.pre_hook] : null;
    let speed = actionObj.speed ? parseInt(actionObj.speed) : "fast";
    let allowedCommonAnimations = ['fadeIn', 'fadeOut', 'slideUp', 'slideDown', 'slideToggle', 'fadeToggle', 'toggle', 'show', 'hide', 'show_modal', 'hide_modal', 'ajax_action'];
    let eventsNeedsValuesInCallback = ['change', 'focus', 'keyup', 'input', 'keydown', 'keypress', 'submit', 'blur'];

    if (preHook) {
        preHook(elem, targetElem, event);
    }

    if (action) {
        if (allowedCommonAnimations.includes(animation)) {
            targetElem[animation](speed, callback ? callback.bind(null, elem, targetElem, event) : null);
        } else if (animation && animationRegistry[animation]) {
            animationRegistry[animation](targetElem, actionObj);
        } else if (actionRegistry[action]) {
            actionRegistry[action](elem, targetElem, actionObj, event);
        } else {
            performDefaultActions(action, elem, targetElem, actionObj);
        }
    }

    if (callback) {
        if (eventsNeedsValuesInCallback.includes(eventType)) {
            let value = getValueFromElement(elem);
            callback(elem, targetElem, event, value);
        } else {
            callback(elem, targetElem, event);
        }
    }
}


/**
 * Performs default actions on the target element.
 * @param {string} action - The action to perform.
 * @param elem - The jQuery object representing the element that triggered the event.
 * @param {object} targetElem - The jQuery object representing the target element.
 * @param {object} actionObj - An object containing the parsed action details.
 * @returns {boolean} - True if the action was performed successfully, false otherwise.
 * Don't use this function directly.
 */
function performDefaultActions(action, elem, targetElem, actionObj) {
    switch (action) {
        case 'toggle':
            targetElem.toggle(actionObj.speed);
            break;
        case 'show':
            targetElem.show(actionObj.speed);
            break;
        case 'hide':
            targetElem.hide(actionObj.speed);
            break;
        case 'add_class':
            targetElem.addClass(actionObj.add_class);
            break;
        case 'remove_class':
            targetElem.removeClass(actionObj.remove_class);
            break;
        case 'toggle_class':
            targetElem.toggleClass(actionObj.toggle_class);
            break;
        case 'attr':
            targetElem.attr(actionObj.attr_name, actionObj.attr_value);
            break;
        case 'remove_attr':
            targetElem.removeAttr(actionObj.remove_attr);
            break;
        case 'empty':
            targetElem.empty();
            break;
        case 'append':
            targetElem.append(actionObj.content);
            break;
        case 'prepend':
            targetElem.prepend(actionObj.content);
            break;
        case 'remove':
            targetElem.remove();
            break;
        case 'show_modal':
            /*initializeModelData(targetElem, actionObj.init_data);
            targetElem.addClass(actionObj.intro_class || 'popupIntro');
            if (actionObj.body_intro !== undefined && actionObj.body_intro !== '' && actionObj.body_intro === true) {
                $('body').addClass('bodyIntro');
            }*/
            showModal({
                element: elem,
                target: targetElem,
                introClass: actionObj.intro_class,
                bodyIntro: actionObj.body_intro,
                initData: actionObj.init_data,
                speed: actionObj.speed,
            });
            break;
        case 'hide_modal':
            /*targetElem.removeClass(actionObj.intro_class || 'popupIntro');
            if (actionObj.body_intro !== undefined && actionObj.body_intro !== '' && actionObj.body_intro === true) {
                $('body').removeClass('bodyIntro');
            }*/
            hideModal({
                element: elem,
                target: targetElem,
                introClass: actionObj.intro_class,
                bodyIntro: actionObj.body_intro,
                speed: actionObj.speed,
            });
            break;
        case 'ajax_action':
            handleAjaxRequest(elem, actionObj);
            break;
        default:
            console.warn(`Unknown action: ${action}`);
    }
}


/**
 * Parses the action details string into an object.
 * @param {string} actionDetails - A string containing the action details in the format `key: value, key: value`.
 * @returns {object} - An object containing the parsed action details.
 * Don't use this function directly.
 */
function parseActionDetails(actionDetails) {
    let actionObj = {};
    let regex = /(\w+)\s*:\s*([^,{}]+|\{[^{}]*\})(?=\s*,|$)/g;
    let matches;

    while ((matches = regex.exec(actionDetails)) !== null) {
        let key = matches[1].trim();
        let value = matches[2].trim();
        // If value contains curly braces, it's an object
        if (value.startsWith('{') && value.endsWith('}')) {
            actionObj[key] = parseNestedObject(value);
        } else {
            actionObj[key] = value;
        }
    }
    return actionObj;
}

/**
 * Helper function to parse nested objects inside attributes.
 * @param {string} nestedString - A string containing the nested object in the format `{key: value, key: value}`.
 * @returns {object} - An object containing the parsed nested object.
 * Don't use this function directly.
 */
function parseNestedObject(nestedString) {
    let obj = {};
    let regex = /(\w+)\s*:\s*([^,{}]+|\{[^{}]*\})(?=\s*,|$)/g;
    let matches;

    while ((matches = regex.exec(nestedString)) !== null) {
        let key = matches[1].trim();
        let value = matches[2].trim();

        // If value contains curly braces, it's an object
        if (value.startsWith('{') && value.endsWith('}')) {
            obj[key] = parseNestedObject(value);
        } else {
            obj[key] = value;
        }
    }

    return obj;
}