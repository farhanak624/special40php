/**
 * Function to handle ajax request invoked by an event.
 * @param {object} elem - The jQuery object representing the element that triggered the event.
 * @param {object} actionObj - An object containing the parsed action details.
 * @returns {void}
 * keys in actionObj:
 *      url - url to send the request to. e.g. /api/v1/users
 *      method - method to use for the request, ie create or update
 *      input_fields_identifier - the attribute identifier of the input fields to get the data from. e.g. create_input, update_input
 *      form_container - the container of the form, if the form is not directly in the section. e.g. #mainForm
 *      show_loader - whether to show the loader, optional, defaults to true
 *      multipart - whether the request is a multipart request, optional, defaults to false
 *      data_optimize_function - the function to optimize the data before sending, optional
 *      success_function - the function to call on success, optional. predefined functions are reloadPage, close, reset, goBack, refreshArea, redirectTo. use custom function name for custom functions
 *      error_function - the function to call on error, optional. pass object with key as error code and value as function name
 *      success_message - the message to show on success, optional
 *      error_message - the message to show on error, optional
 *      redirection_url - the url to redirect to on success, optional only if success_function is redirectTo
 *      refresh_area_selector - the selector of the area to refresh on success, optional only if success_function is refreshArea
 *
 * <button
 *      click="{
 *          action: 'show_modal',
 *          url: '/api/v1/users',
 *          method: 'create',
 *          input_fields_identifier: 'create_input',
 *          form_container: '#mainForm',
 *          show_loader: true,
 *          multipart: false,
 *          data_optimize_function: 'optimizeData',
 *          success_function: 'reloadPage',
 *          error_function: {
 *          404: 'close',
 *          500: 'reset'
 *          },
 *          success_message: 'User created successfully',
 *          error_message: 'User creation failed',
 *          redirection_url: '/users',
 *          refresh_area_selector: '#usersList'
 *      }"
 * >
 */

function handleAjaxRequest(elem, actionObj) {
    let button = elem;
    let url = actionObj.url;
    let method = actionObj.method;
    let inputFieldIdentifier = actionObj.input_fields_identifier ? actionObj.input_fields_identifier : method === 'create' ? 'create_input' : 'update_input';
    let formContainer = actionObj.form_container ? actionObj.form_container : '';
    let inputSelector = formContainer !== '' ? `${formContainer} [${inputFieldIdentifier}]` : `[${inputFieldIdentifier}]`;
    let data = getFormData(inputSelector, inputFieldIdentifier);
    let showLoader = actionObj.show_loader;
    let multipart = actionObj.multipart ? actionObj.multipart : false;
    let dataOptimizeFunction = actionObj.data_optimize_function;
    let groupFieldsUnderData = actionObj.group_values_under_data_array;
    if (groupFieldsUnderData === undefined) {
        groupFieldsUnderData = true;
    }else{
        groupFieldsUnderData = parseBoolean(groupFieldsUnderData);
    }
    if (method === 'update') {
        let id = actionObj.item_id;
        if(id === undefined){
            id = elem.attr('item_id');
        }
        data = {
            id: id,
            data: data
        }
    }else{
        if(groupFieldsUnderData){
            data = {
                data: data
            }
        }else{
            data = data;
        }
    }
    if (dataOptimizeFunction !== undefined) {
        console.log(dataOptimizeFunction);
        console.log(window[dataOptimizeFunction]);
        data = window[dataOptimizeFunction](data, multipart);
    }
    let responseFunctions = ajaxReturnDataHandlingFunctions(button, actionObj);
    post({
        url: url,
        data: data,
        multipart: multipart,
        success: responseFunctions.success,
        error: responseFunctions.error,
        button: button,
        showLoader: showLoader
    });

}

/**
 * function to handle ajax request
 * @param options
 * @param options.button - button that triggered the ajax request, if not button is there, just ignore
 * @param options.url - url to send the request to
 * @param options.data - data to send with the request
 * @param options.multipart - whether the request is a multipart request, if not specified, it will default to false
 * @param options.success - function to call on success, if not specified, it will default to empty object
 * @param options.error - function to call on error, if not specified, it will default to empty object
 * @param options.showLoader - whether to show loader, if not specified, it will default to true
 *
 */
function post(options) {
    return ajaxRequest({
        button: options.button,
        method: "post",
        url: options.url,
        data: options.data,
        multipart: options.multipart,
        success: options.success,
        error: options.error,
        showLoader: options.showLoader
    });
}

/**
 * function to handle ajax request
 * @param options
 * @param options.button - button that triggered the ajax request, if not button is there, just ignore
 * @param options.url - url to send the request to
 * @param options.data - data to send with the request
 * @param options.multipart - whether the request is a multipart request, if not specified, it will default to false
 * @param options.success - function to call on success, if not specified, it will default to empty object
 * @param options.error - function to call on error, if not specified, it will default to empty object
 * @param options.showLoader - whether to show loader, if not specified, it will default to true
 *
 */
function get(options) {
    return ajaxRequest({
        button: options.button,
        method: "post",
        url: options.url,
        data: options.data,
        success: options.success,
        error: options.error,
        showLoader: options.showLoader
    });
}

/**
 * Function to handle ajax request
 * @param options
 * @returns {Promise<unknown | void>}
 * function not to be used directly, use get or post instead
 */
function ajaxRequest(options) {
    const {
        button = null,
        method = "get",
        url,
        data,
        multipart = false,
        success = "",
        error = "",
        showLoader = true
    } = options;

    if (button !== null) {
        button.prop("disabled", true);
        button.hide();
    }

    let headers = {
        "Content-Type": multipart ? "multipart/form-data" : "application/json"
    };

    const requestData = multipart ? data : JSON.stringify(data);

    return axios({
        method: method,
        url: url,
        data: requestData,
        headers: headers,
        noLoader: showLoader
    }).then(function (response) {
        let callBackOptions = {};
        if (success !== "" && typeof success === "function") {
            callBackOptions.success = success;
        }
        if (error !== "") {
            $.each(error, function (errorCode, errorFunction) {
                callBackOptions[errorCode] = errorFunction;
            });
        }
        if (button !== null) {
            button.prop("disabled", false);
            button.show();
        }
        processAjaxReturnData(response.data, callBackOptions);
    }).catch(function (response) {
        if (button !== null) {
            button.prop("disabled", false);
            button.show();
        }
    });
}


/*
    * Function to handle the data returned from an ajax request.
    * @param {object} data - The data returned from the request.
    * @param {object} callBackOptions - An object containing the functions to call on success and error.
    * @returns {void}
    * function not to be used directly, use get or post instead
 */
function ajaxReturnDataHandlingFunctions(element, config) {
    let commonDefinedFunctions = ["reloadPage", "close", "reset", "goBack", "refreshArea", "redirectTo"];
    let successFunctionReference = config.success_function;
    let errorFunctionReference = config.error_function;
    let successMessage = config.success_message ? config.success_message : "";
    let errorMessage = config.error_message ? config.error_message : "";
    let successFunction = "";
    let errorFunction = "";
    if (successFunctionReference !== undefined) {
        if (!commonDefinedFunctions.includes(successFunctionReference)) {
            successFunction = window[successFunctionReference];
        } else {
            successFunction = ajaxCommonStatusResponses(successFunctionReference, element, config, successMessage, false);
        }
    }
    if (errorFunctionReference !== undefined) {
        if (!commonDefinedFunctions.includes(errorFunctionReference)) {
            errorFunction = window[errorFunctionReference];
        } else {
            errorFunction = ajaxCommonStatusResponses(errorFunctionReference, element, config, errorMessage, true);
        }
    }
    return {
        success: successFunction,
        error: errorFunction
    }
}

/*
    * Function to handle the data returned from an ajax request.
    * @param {object} data - The data returned from the request.
    * @param {object} callBackOptions - An object containing the functions to call on success and error.
    * @returns {void}
    * function not to be used directly, use ajaxRequest, get or post instead
 */
function ajaxCommonStatusResponses(method, element, config, message = "", error = false) {
    return function (response) {
        if (error) {
            notify("error", "Error!", message);
        } else if (message !== "") {
            notify("success", "Success!", message);
        }
        const actions = {
            reloadPage: () => location.reload(),
            redirectTo: () => location.href = config.redirection_url,
            refreshArea: () => {
                let refreshArea = config.refresh_area_selector;
                if (refreshArea) {
                    refreshPageArea(refreshArea.startsWith("#") || refreshArea.startsWith(".") || refreshArea.startsWith("[") ? refreshArea : `#${element.closest(refreshArea).attr("id")}`);
                }
                element.closest("section").removeClass("popupIntro");
            },
            close: () => element.closest("section").removeClass("popupIntro"),
            reset: () => {
                let form = element.closest("form");
                form.find("input, textarea, select, selector").each(function () {
                    if ($(this).attr("type") === "checkbox" || $(this).attr("type") === "radio") {
                        $(this).prop("checked", false);
                    } else {
                        $(this).is("selector") ? $(this).value("") : $(this).val("");
                    }
                });
            },
            goBack: () => window.history.back()
        };

        if (actions[method]) {
            setTimeout(actions[method], 1000);
        }
    }
}


const ajaxMainLoader = $("#ajaxLoader");

axios.interceptors.request.use((config) => {
    if (!config.noLoader) {
        ajaxMainLoader.show();
    }
    return config;
}, (error) => {
    ajaxMainLoader.fadeOut('fast');
    return Promise.reject(error);
});

axios.interceptors.response.use((response) => {
    if (!response.config.noLoader) {
        ajaxMainLoader.fadeOut('fast');
    }
    return response;
}, (error) => {
    ajaxMainLoader.fadeOut('fast');
    return Promise.reject(error);
});