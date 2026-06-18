/*$(document).ready(function () {
    setTimeout(function () {
        $('.popupContactForm').fadeIn().addClass("popupFormIntro");
    }, 10000);
});*/
let checkFormSubmitted1 = false;
$("#form1").on('submit', function (e) {
    e.preventDefault();
    if (checkFormSubmitted1) {
        return false;
    }
    let dataArray = {};
    $("#form1 [booking_input]").each(function () {
        let key = $(this).attr("booking_input");
        let value = $(this).val();
        dataArray[key] = value;
    });
    $(".loader").css('display', 'block');
    checkFormSubmitted1 = true;

    $.ajax({
        type: "post",
        url: "/leads/create",
        data: {data:JSON.stringify(dataArray)},
        validation: function () {
            $(".messageBox").text('Please fill all fields').css('color', 'red');
            checkFormSubmitted1 = false;
        },
        success: function (data) {

            $("#submitBtn1").hide();
            location.href = "thankyou.html"

        }

    });
});
let checkFormSubmitted2 = false;
$("#form2").on('submit', function (e) {
    e.preventDefault();
    if (checkFormSubmitted2) {
        return false;
    }
    let dataArray = {};
    $("#form2 [booking_input]").each(function () {
        let key = $(this).attr("booking_input");
        let value = $(this).val();
        dataArray[key] = value;
    });
    $(".loader").css('display', 'block');
    checkFormSubmitted2 = true;

    $.ajax({
        type: "post",
        url: "/leads/create",
        data: {data:JSON.stringify(dataArray)},
        validation: function () {
            $(".messageBox").text('Please fill all fields').css('color', 'red');
            checkFormSubmitted2 = false;
        },
        success: function (data) {

            $("#submitBtn2").hide();
            location.href = "thankyou.html"

        }

    });
});
let checkFormSubmitted3 = false;
$("#form3").on('submit', function (e) {
    e.preventDefault();
    if (checkFormSubmitted3) {
        return false;
    }
    let dataArray = {};
    $("#form3 [booking_input]").each(function () {
        let key = $(this).attr("booking_input");
        let value = $(this).val();
        dataArray[key] = value;
    });
    $(".loader").css('display', 'block');
    checkFormSubmitted3 = true;

    $.ajax({
        type: "post",
        url: "/leads/create",
        data: {data:JSON.stringify(dataArray)},
        validation: function () {
            $(".messageBox").text('Please fill all fields').css('color', 'red');
            checkFormSubmitted3 = false;
        },
        success: function (data) {

            $("#submitBtn3").hide();
            location.href = "thankyou.html"

        }

    });
});








$(document).ready(function () {
    $('input[required]').each(function () {
        var inputId = $(this).attr('id');
        var label = $('label[for="' + inputId + '"]');
        var asterisk = $('<span>').text(' * ').addClass('required-asterisk');
        label.append(asterisk);
    });
});


$('textarea').on('input', function () {
    const elem = $(this);
    elem.css('height', "5px");
    elem.css("height", elem.css("scrollHeight") + "px");
});

const uid = function () {
    return Date.now().toString(36) + Math.random().toString(36).substr(2);
}
$(document).on('click', '[rowGeneratorAddRowButton]', function (e) {
    e.preventDefault();
    let button = $(this);
    let rowGenerator = button.closest('[rowGenerator]');
    let rowData = rowGenerator.find('[rowGeneratorRow]').first().clone();
    let row = button.closest('[rowGeneratorRow]');
    let callback = button.attr('rowGeneratorCallback');
    rowData.find('[id]').each(function () {
        let elem = $(this);
        let uniqueId = uid();
        elem.attr('id', elem.attr('id') + "-" + uniqueId);
        elem.attr('name', elem.attr('name') + "-" + uniqueId);
        elem.siblings().attr('for', elem.siblings().attr('for') + "-" + uniqueId);
    });
    //console.log(row);
    row.after(rowData);
    if (callback !== "") {
        eval(callback + "(rowData)");
    }
});
$(document).on('click', '[rowGeneratorDeleteRowButton]', function (e) {
    e.preventDefault();
    let button = $(this);
    let callback = button.attr('rowGeneratorCallback');
    let row = button.closest('[rowGeneratorRow]');
    row.remove();
    if (callback !== "") {
        eval(callback + "()");
    }
});