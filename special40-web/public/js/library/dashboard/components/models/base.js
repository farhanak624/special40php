$(document).on("click", "[show_update_partial_data_model]", function (e) {
    e.preventDefault();
    let button = $(this);
    let selectedItemId = button.attr("item_id");
    let model = button.attr("show_update_partial_data_model");
    let modelData = button.attr("model_data");
    modelData = JSON.parse(modelData);
    let modelElement = $(model);
    modelElement.find("[update_partial_data_button]").attr("item_id", selectedItemId);
    $.each(modelData, function (key, value) {
        let elem = modelElement.find("[update_partial_data_data='" + key + "']");
        if (elem.is("input") || elem.is("textarea")) {
            if (elem.attr("type") === "datetime-local") {
                value = value.replace(" ", "T");
            }
            elem.val(value);
        } else if (elem.is("select")) {
            elem.val(value);
            elem.trigger("change");
        } else if (elem.is("selector")) {
            elem.value(value);
            elem.trigger("change");
        } else if (elem.is("input[type='checkbox']")) {
            elem.prop("checked", value);
        } else if (elem.is("input[type='radio']")) {
            model.find("[update_partial_data_input='" + key + "'][value='" + value + "']").prop("checked", true);
        } else if (elem.is("img")) {
            elem.attr("src", value);
        } else {
            elem.html(value);
        }
    });
    modelElement.addClass("popupIntro");
});

$(document).on("click", "[update_partial_data_button]", function (e) {
    e.preventDefault();
    let button = $(this);
    let containerSelector = "section";
    if (button.attr("form_container") !== undefined) {
        containerSelector = button.attr("form_container");
    }
    let modelId = button.closest(containerSelector).attr("id");
    let selectedItemId = button.attr("item_id");
    if(selectedItemId === undefined){
        let ids = [];
        $("[data_row_check_box]").each(function () {
            if ($(this).is(":checked")) {
                ids.push($(this).val());
            }
        });
        if(ids.length === 0){
            notify('error','Error!','Please select at least one item');
            return false;
        }
        selectedItemId = JSON.stringify(ids);
    }
    let data = {
        id: selectedItemId,
        data: getFormData("#" + modelId + " [update_partial_data_input]", "update_partial_data_input")
    }
    let url = button.attr("upload_url");
    let dataOptimizeFunction = button.attr("data_optimize_function");
    let multipart = button.attr("multipart");
    multipart = multipart === "true";
    if (dataOptimizeFunction !== undefined) {
        data = window[dataOptimizeFunction](data, multipart);
    }
    let responseFunctions = ajaxReturnDataHandlingFunctions(button);
    post({
        url: url,
        data: data,
        multipart: multipart,
        success: responseFunctions.success,
        error: responseFunctions.error,
        button: button,
        showLoader: true
    });
});