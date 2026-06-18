
const passwordConfig = {
    length: {
        min: 6,
        max: 20
    },
    hasNumber: true,
    hasUpperCase: true,
    hasLowerCase: false,
    hasSpecialCharacter: false
}

const phoneConfig = {
    country: 'India',
}
let messageAreaIdentifier = '.messageBox';

let validatePhoneNumber = true;



function isPassword(password) {
    if (password.length < passwordConfig.length.min || password.length > passwordConfig.length.max) {
        return false;
    }
    if (passwordConfig.hasNumber && !/\d/.test(password)) {
        return false;
    }
    if (passwordConfig.hasUpperCase && !/[A-Z]/.test(password)) {
        return false;
    }
    if (passwordConfig.hasLowerCase && !/[a-z]/.test(password)) {
        return false;
    }
    if (passwordConfig.hasSpecialCharacter && !/[^A-Za-z0-9]/.test(password)) {
        return false;
    }
    return true;
}

function removeValidationErrors(element) {
    let messageBox = element.closest('[input_container]').find(messageAreaIdentifier);
    $(messageBox).each(function () {
        $(this).hide();
        $(this).text('');
        $(this).attr('mode', '');
        $(this).closest('[input_container]').attr('mode', '');
    });
}


function handleValidationError(element,field,typeOfError,message="please enter value") {
    let inputContainer = element.closest('[input_container]');
    console.log(element);
    inputContainer.attr('mode', 'error');
    let messageBox = inputContainer.find(messageAreaIdentifier);
    formMessageError(messageBox, message);
    inputContainer[0].scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
    let data = getValueFromElement(element);
    throw new Error("validation error on field- "+field+"-" + typeOfError + " - " + data + " - " + message);
}


function validateRequiredInput(element,field) {
    let data = getValueFromElement(element);
    if (data === '' || data === undefined || data === null) {
        handleValidationError(element,field, 'required');
    }
}

function validateInteger(element,field) {
    let max = element.attr('max');
    let min = element.attr('min');
    let data = getValueFromElement(element);
    if (data === '') {
        handleValidationError(element,field, 'required');
    }
    if (!isInteger(data)) {
        handleValidationError(element,field, 'integer', 'please enter valid integer');
    }
    if (max !== undefined && data > max) {
        handleValidationError(element,field, 'max', `please enter value less than ${max}`);
    }
    if (min !== undefined && data < min) {
        handleValidationError(element,field, 'min', `please enter value greater than ${min}`);
    }
}

function isInteger(data,field) {
    return /^\d+$/.test(data);
}

function validateFloat(element,field) {
    let max = element.attr('max');
    let min = element.attr('min');
    let data = getValueFromElement(element);
    if (data === '') {
        handleValidationError(element,field, 'required');
    }
    if (!isFloat(data)) {
        handleValidationError(element,field, 'float', 'please enter valid float');
    }
    if (max !== undefined && data > max) {
        handleValidationError(element,field, 'max', `please enter value less than ${max}`);
    }
    if (min !== undefined && data < min) {
        handleValidationError(element,field, 'min', `please enter value greater than ${min}`);
    }
}

function isFloat(data) {
    return /^\d+\.\d+$/.test(data);
}

function validateDate(element,field) {
    let data = getValueFromElement(element);
    let min = element.attr('min');
    let max = element.attr('max');
    if (data === '') {
        handleValidationError(element,field, 'date');
    }
    if (!isDate(data)) {
        handleValidationError(element,field, 'date', 'please enter valid date');
    }
    if (min !== undefined && data < min) {
        handleValidationError(element,field, 'min', `please enter date after ${min}`);
    }
    if (max !== undefined && data > max) {
        handleValidationError(element,field, 'max', `please enter date before ${max}`);
    }
}


function isDate(data) {
    return /^\d{4}-\d{2}-\d{2}$/.test(data);
}

function validateEmail(element,field) {
    let data = getValueFromElement(element);
    if (data === '') {
        handleValidationError(element,field, 'email');
    }
    if (!isEmail(data)) {
        handleValidationError(element,field, 'email', 'please enter valid email');
    }
}

function isEmail(email,field) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validatePhone(element,field) {
    if(!validatePhoneNumber){
        return;
    }
    let data = getValueFromElement(element);
    if (data === '') {
        handleValidationError(element,field, 'phone');
    }
    if (!isPhone(data)) {
        handleValidationError(element,field, 'phone', 'please enter valid phone number');
    }
}

function isPhone(phoneNumber,field) {
    const normalizedNumber = phoneNumber.replace(/\D/g, '');
    const patterns = {
        UAE: /^(\+971|971)?[0-9]{9}$/,
        Qatar: /^(\+974|974)?[0-9]{8}$/,
        Saudi: /^(\+966|966)?[0-9]{9}$/,
        USA: /^(\+1|1)?[0-9]{10}$/,
        India: /^(\+91|91)?[0-9]{10}$/,
        Canada: /^(\+1|1)?[0-9]{10}$/,
        Australia: /^(\+61|61)?[0-9]{9}$/,
        UK: /^(\+44|44)?[0-9]{10}$/,
        Germany: /^(\+49|49)?[0-9]{11}$/,
        France: /^(\+33|33)?[0-9]{9}$/,
        Italy: /^(\+39|39)?[0-9]{10}$/,
        Brazil: /^(\+55|55)?[0-9]{11}$/,
        SouthAfrica: /^(\+27|27)?[0-9]{9}$/,
        Japan: /^(\+81|81)?[0-9]{10}$/,
        SouthKorea: /^(\+82|82)?[0-9]{10}$/,
        Mexico: /^(\+52|52)?[0-9]{10}$/,
        Argentina: /^(\+54|54)?[0-9]{10}$/,
        Chile: /^(\+56|56)?[0-9]{9}$/,
        Colombia: /^(\+57|57)?[0-9]{10}$/,
        Peru: /^(\+51|51)?[0-9]{9}$/,
        Venezuela: /^(\+58|58)?[0-9]{10}$/,
        Turkey: /^(\+90|90)?[0-9]{10}$/,
        Egypt: /^(\+20|20)?[0-9]{10}$/,
        Morocco: /^(\+212|212)?[0-9]{9}$/,
        Algeria: /^(\+213|213)?[0-9]{9}$/,
        Tunisia: /^(\+216|216)?[0-9]{8}$/,
        Lebanon: /^(\+961|961)?[0-9]{8}$/,
        Jordan: /^(\+962|962)?[0-9]{9}$/,
        Kuwait: /^(\+965|965)?[0-9]{8}$/,
        Oman: /^(\+968|968)?[0-9]{8}$/,
        Bahrain: /^(\+973|973)?[0-9]{8}$/,
        Israel: /^(\+972|972)?[0-9]{9}$/,
        Pakistan: /^(\+92|92)?[0-9]{10}$/,
        Bangladesh: /^(\+880|880)?[0-9]{10}$/,
        SriLanka: /^(\+94|94)?[0-9]{10}$/,
        Nepal: /^(\+977|977)?[0-9]{10}$/,
        Myanmar: /^(\+95|95)?[0-9]{9}$/,
        Vietnam: /^(\+84|84)?[0-9]{10}$/,
        Thailand: /^(\+66|66)?[0-9]{9}$/,
        Malaysia: /^(\+60|60)?[0-9]{10}$/,
        Singapore: /^(\+65|65)?[0-9]{8}$/,
        Philippines: /^(\+63|63)?[0-9]{10}$/,
        NewZealand: /^(\+64|64)?[0-9]{9}$/,
        Ireland: /^(\+353|353)?[0-9]{9}$/,
        Portugal: /^(\+351|351)?[0-9]{9}$/,
        Spain: /^(\+34|34)?[0-9]{9}$/,
        Greece: /^(\+30|30)?[0-9]{10}$/,
        Switzerland: /^(\+41|41)?[0-9]{9}$/,
        Austria: /^(\+43|43)?[0-9]{10}$/,
        Netherlands: /^(\+31|31)?[0-9]{9}$/,
        Sweden: /^(\+46|46)?[0-9]{10}$/,
        Norway: /^(\+47|47)?[0-9]{8}$/,
        Denmark: /^(\+45|45)?[0-9]{8}$/,
        Finland: /^(\+358|358)?[0-9]{6,12}$/,
        Poland: /^(\+48|48)?[0-9]{9}$/,
        Hungary: /^(\+36|36)?[0-9]{9}$/,
        CzechRepublic: /^(\+420|420)?[0-9]{9}$/,
        Slovakia: /^(\+421|421)?[0-9]{9}$/,
        Croatia: /^(\+385|385)?[0-9]{9}$/,
        Serbia: /^(\+381|381)?[0-9]{8,9}$/,
        Romania: /^(\+40|40)?[0-9]{10}$/,
        Bulgaria: /^(\+359|359)?[0-9]{8,10}$/
    };
    const pattern = patterns[phoneConfig.country];

    if (!pattern) {
        throw new Error('Invalid country code');
    }

    return pattern.test(normalizedNumber);
}


function validatePassword(element,field) {
    let data = getValueFromElement(element);
    if (data === '') {
        handleValidationError(element,field, 'password');
    }
    if (!isPassword(data)) {
        let passwordCondiitons = '<ul><li>Please enter valid password</li>';
        passwordCondiitons += `<li>must be between ${passwordConfig.length.min} and ${passwordConfig.length.max} characters</li>`;
        if (passwordConfig.hasNumber) {
            passwordCondiitons += '<li>must contain at least one number</li>';
        }
        if (passwordConfig.hasUpperCase) {
            passwordCondiitons += '<li>must contain at least one uppercase letter</li>';
        }
        if (passwordConfig.hasLowerCase) {
            passwordCondiitons += '<li>must contain at least one lowercase letter</li>';
        }
        if (passwordConfig.hasSpecialCharacter) {
            passwordCondiitons += '<li>must contain at least one special character</li>';
        }
        passwordCondiitons += '</ul>';
        handleValidationError(element,field, 'password', passwordCondiitons);
    }
}

function validateConfirmPassword(element, passwordElement,field) {
    let data = getValueFromElement(element);
    let passwordData = getValueFromElement(passwordElement);
    if (data === '') {
        handleValidationError(element,field, 'confirm password');
    }
    if (data !== passwordData) {
        handleValidationError(element,field, 'confirm_password', 'passwords do not match');
    }
}

function validateElement(element,field) {
    removeValidationErrors(element);
    if(element.is("[required]")){
        validateRequiredInput(element,field);
    }else{
        let data = getValueFromElement(element);
        if(data === '' || data === undefined || data === null){
            return;
        }
    }
    if(element.attr('type') === 'email'){
        validateEmail(element,field);
    }
   /* if(element.attr('type') === 'password'){
        validatePassword(element);
    }*/
    if(element.attr('type') === 'tel'){
        validatePhone(element,field);
    }
    if(element.attr('type') === 'number'){
        validateInteger(element,field);
    }
    if(element.attr('type') === 'date'){
        validateDate(element,field);
    }
    if(element.attr('type') === 'float'){
        validateFloat(element,field);
    }
    if(element.attr('confirm_password') !== undefined){
        validateConfirmPassword(element, element.closest('form').find('[type="password"]'),field);
    }

}


function instantFormValidation(formSelector) {
    $(formSelector).find('input, textarea, select, selector').each(function () {
        $(this).on('blur', function (e) {
            validateElement($(this));
        });
    });
}

function showFormMessage(element, message, mode) {
    let containsHTML = false;
    if (message.includes('<') && message.includes('>')) {
        containsHTML = true;
    }
    if (containsHTML) {
        element.html(message);
    }else{
        element.text(message);
    }
    element.attr('mode', mode);
    element.show('fast');
}

function resetMessageBoxes() {
    const messageBox = $(messageAreaIdentifier);
    $(messageBox).each(function () {
        $(this).hide();
        $(this).text('');
        $(this).attr('mode', '');
        $(this).closest('[input_container]').attr('mode', '');
    });
}


function formMessageError(element, message) {
    showFormMessage(element, message, 'error');
}

function formMessageSuccess(element, message) {
    showFormMessage(element, message, 'success');
}

function formMessageWarning(element, message) {
    showFormMessage(element, message, 'warning');
}

function formMessageInfo(element, message) {
    showFormMessage(element, message, 'Info');
}





