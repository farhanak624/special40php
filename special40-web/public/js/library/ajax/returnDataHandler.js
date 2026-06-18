/**
 * Processes the AJAX return data based on various response codes.
 *
 * @param {string|object} responseData - The response data from the AJAX request. It can be a JSON string or an object.
 * @param {object} func - An object containing callback functions for different response scenarios.
 * @param {function} func.success - Callback function to handle a successful response (code 200).
 * @param {function} func.loginFailure - Callback function to handle login failure (code 401).
 * @param {function} func.validation - Callback function to handle validation errors (code 400, 422).
 * @param {function} func.userNotExists - Callback function to handle scenario where the user doesn't exist (code 105).
 * @param {function} func.userExists - Callback function to handle scenario where the user already exists (code 106).
 * @param {function} func.authorization - Callback function to handle authorization errors (code 403, 401).
 * @param {function} func.error - Callback function to handle generic errors or unexpected response codes.
 */
function processAjaxReturnData(responseData, func = {
    success: null,
    loginFailure: null,
    validation: null,
    userNotExists: null,
    userExists: null,
    authorization: null,
    error: null
}) {
    try {
        // Parse responseData if it is in JSON string format
        if (isJSON(responseData)) {
            responseData = JSON.parse(responseData);
        }
        // Extract the response code and message from the response data
        const response = parseInt(responseData.response);
        const ajaxReturnData = ('data' in responseData) ? responseData.data : '';
        const ajaxReturnMessage = ('message' in responseData) ? responseData.message : '';

        // Handle response based on the code
        switch (response) {
            case 200:  // Success
                if (typeof func.success === "function") {
                    func.success(responseData);
                }
                break;

            case 400:  // Bad Request / Validation Error
            case 422:  // Validation Error
                if (typeof func.validation === "function") {
                    func.validation(responseData);
                } else {
                    notify('error', 'Error!', "Invalid data");
                }
                break;

            case 401:  // Not Authenticated / Login Failure
                if (typeof func.loginFailure === "function") {
                    func.loginFailure(responseData);
                } else {
                    notify('error', 'Error!', "Invalid credentials");
                }
                break;

            case 105:  // User Not Exists
                if (typeof func.userNotExists === "function") {
                    func.userNotExists(responseData);
                } else {
                    notify('error', 'Error!', "User not exists");
                }
                break;

            case 106:  // User Exists
                if (typeof func.userExists === "function") {
                    func.userExists(responseData);
                } else {
                    notify('error', 'Error!', "User already exists");
                }
                break;

            case 403:  // Not Authorized
                if (typeof func.authorization === "function") {
                    func.authorization(responseData);
                } else {
                    notify('error', 'Error!', "You are not authorized");
                }
                break;

            case 404:  // Resource Not Found
                notify('error', 'Error!', "Resource not found");
                break;

            case 405:  // Method Not Allowed
                notify('error', 'Error!', "Method not allowed");
                break;

            case 500:  // Internal Server Error
                notify('error', 'Error!', "Internal server error");
                break;

            default:  // Other Errors
                if (typeof func.error === "function") {
                    func.error(responseData);
                } else {
                    notify('error', 'Error!', ajaxReturnMessage);
                }
                break;
        }
    } catch (err) {
        console.error('Error processing AJAX return data:', err);  // Log any errors that occur during processing
        if (typeof func.error === "function") {
            func.error({message: 'An error occurred while processing the response data.'});
        }
    }
}