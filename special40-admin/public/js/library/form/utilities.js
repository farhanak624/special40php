function passwordTextShow(passwordElementSelector, showButtonSelector, hideButtonSelector, toggleClassName) {
    const password = $(passwordElementSelector);
    if (password.attr("type") === "password") {
        password.attr("type", "text");
    } else {
        password.attr("type", "password");
    }
    $(showButtonSelector).toggleClass(toggleClassName);
    $(hideButtonSelector).toggleClass(toggleClassName);
}

function uniqueid() {
    return Date.now().toString(36) + Math.random().toString(36).substr(2);
}

function showButtonLoading(element) {
    element.find('span').append('<i class="loader"></i>');
    element.prop('disabled', true);
}

function hideButtonLoading(element) {
    element.find("i").remove();
    element.prop('disabled', false);
}


function initializeFormElementsWithValue() {
    $("select[value]").each(function () {
        const value = $(this).attr('value');
        if (value !== "") {
            $(this).val(value);
        } 
    });
    $("[checked_value]").each(function () {
        let name = $(this).attr('name');
        let checkedValue = $(this).attr('checked_value');
        let value = $(this).attr('value');
        if (value === checkedValue) {
            $(this).attr("checked", "checked");
        }
    });
    $("[selected_value]").each(function () {
        let name = $(this).attr('name');
        let value = $(this).attr('selected_value');
        let row = $(this).closest('[input_container]');
        let selector = "input[type='radio'][name='" + name + "'][value='" + value + "']";
        row.find(selector).attr("checked", "checked");
    });
}
initializeFormElementsWithValue();

$(document).on('change', '[image_upload_input]', function (event) {
    const input = $(this);
    if (input[0].files && input[0].files[0]) {
        let reader = new FileReader();
        reader.onload = function (e) {
            input.closest('[input_container]').find("[image_upload_preview]").attr("src", e.target.result);
        };
        reader.readAsDataURL(input[0].files[0]);
    }
});

