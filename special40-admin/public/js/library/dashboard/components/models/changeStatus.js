
$(document).on("click", ".showChangeStatusModal", function (e) {
    let activeStatus = $(this).attr("active_status");
    let newStatus = $(this).attr("new_status");
    let selectedItemId = $(this).attr("item_id");
    let title = $(this).attr("title");
    let model = $(".changeStatusPopup");
    $(".statusList").removeClass('activeStatus');
    model.find("[title]").text(title);
    model.find("[active_status]").text(activeStatus);
    model.find("[active_status]").attr('status', activeStatus);
    model.find("[status_input]").val(newStatus);
    model.addClass("popupIntro");
    model.find(".statusList[status_text='"+activeStatus+"']").addClass("activeStatus");
    model.find('[change_status_reason_container]').hide();
    model.find('.primaryStatusReasons').show();
    model.find('.primaryStatusReasons .reasonContainer').scrollTop(0);
    model.find('[change_status_submit_button]').attr('item_id', selectedItemId);
});

$(document).on("click", "[change_status_submit_button]", function (e) {
    e.preventDefault();
    let button = $(this);
    let model = $("#changeStatusModal");
    let containerSelector = "#changeStatusModal [status_update_data]";
    if (button.attr("form_container") !== undefined) {
        let selector = button.attr("form_container");
        containerSelector = selector + " [status_update_data]";
    }
    let data = getFormData(containerSelector, "status_update_data");
    data['id'] = button.attr("item_id");
    let reason_required = model.find("[status_update_data='reason']").attr("required");
    if (data.status === "" || (reason_required !== undefined && data.note === "")) {
        notify("error", "Error!", "Please fill all required fields");
        return;
    }
    let url = button.attr("upload_url");
    let responseFunctions = ajaxReturnDataHandlingFunctions(button);
    post({
        url: url,
        data: data,
        success: responseFunctions.success,
        error: responseFunctions.error
    });
});

$(document).on('click','[change_status_dialog_primary_status]',function(){
    let status = $(this).attr('change_status_dialog_primary_status');
    $('[change_status_reason_container]').hide();
    $('[change_status_reason_container="'+status+'"]').show();
    $('.primaryStatusReasons').hide();
});

$(document).on('click','[change_status_dialog_back]',function(){
    $('[change_status_reason_container]').hide();
    $('.primaryStatusReasons').show();
});

$(document).on('click', "[change_status_multiple_items]", function (e) {
    e.preventDefault();
    let status = $(this).attr('change_status_multiple_items');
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
    let url = $(this).attr('update_url');
    post({
        url: url,
        data: {ids: JSON.stringify(ids), status: status},
        success: function (data) {
            notify(data.status, data.title, data.message);
            if (data.status === 'success') {
                refreshArea();
            }
        },
        error: function (data) {
            notify(data.status, data.title, data.message);
        }
    });
    console.log(ids);
    console.log(status);
});
