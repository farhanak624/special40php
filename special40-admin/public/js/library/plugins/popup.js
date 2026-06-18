/*this file uses jquery*/
function affirm(heading, text,onConfirmCallback) {
    $("body").addClass("bodyIntro");
    const popup = $("#confirmationPopup");
    popup.addClass("popupShow");
    popup.find(".heading").text(heading);
    popup.find(".text").text(text);
    let confirmButton = popup.find(".confirm-button");
    confirmButton.on("click", onConfirmCallback);
}
function prompt(heading, text, callback) {
    $("body").addClass("bodyIntro");
    const popup = $("#promptPopup");
    popup.addClass("popupShow");
    popup.find(".heading").text(heading);
    popup.find(".text").text(text);
    const inputField = popup.find("input");
    const confirmButton = popup.find(".prompt-button");
    confirmButton.on("click", function() {
        callback(inputField.val());
    });
}

function modal(selector) {
    $("body").addClass("bodyIntro");
    $(selector).addClass("popupShow");
}

function timeOutModal(heading, text) {
    const popup = $(".timeOutPopup");
    popup.find(".heading").text(heading);
    popup.find(".text").text(text);
    popup.show();
}

function notify(mode, title, message) {
    let selector = null;
    switch (mode) {
        case "error":
            selector = "#errorAlert";
            break;
        case "success":
            selector = "#successAlert";
            break;
        case "warning":
            selector = "#warningAlert";
            break;
        case "info":
            selector = "#infoAlert";
            break;
    }
    $("body").addClass("bodyIntro");
    const element = $(selector);
    //console.log(element.html());
    element.addClass("popupShow");
    element.find(".heading").text(title);
    element.find(".text").text(message);
}

function bottomNotification(mode,title,message) {
    let selector = null;
    switch (mode) {
        case "error":
            selector = "#errorMessage";
            break;
        case "success":
            selector = "#successMessage";
            break;
        case "warning":
            selector = "#warningMessage";
            break;
        case "info":
            selector = "#infoMessage";
            break;
    }
    $("body").addClass("bodyIntro");
    const element = $(selector);
    element.addClass("popupShow");
    element.find(".heading").text(title);
    element.find(".text").text(message);
}

$(".popupClose").on('click', function (e) {
    e.preventDefault();
    var elem = $(this);
    $("body").removeClass("bodyIntro");
    elem.closest(".popup").removeClass("popupShow");
});

function popupClose() {
    $(".popup").removeClass("popupShow");
    $("body").removeClass("bodyIntro");
}


