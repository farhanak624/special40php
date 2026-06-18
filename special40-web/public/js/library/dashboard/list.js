/* this file uses jquery */
/**
 * +++++++++++++++++++++++++ filter and search section +++++++++++++++++++++++++
 * */
let search = "";
let filter = "";

function setElementValue(elem, value) {
    if (elem.is("selector")) {
        elem.value(value);
    } else {
        elem.val(value);
    }
}

function initializeSearchAndFilter() {
    search = getURLQueryParameter('search');
    filter = getURLQueryParameter('filter');
    if (search) {
        search = JSON.parse(atob(decodeURIComponent(search)));
        let searchKeyValue = Object.keys(search)[0];
        setElementValue($("[search_key]"), searchKeyValue);
        $("[search_value]").val(search[searchKeyValue]);
    }

    if (filter) {
        filter = JSON.parse(atob(decodeURIComponent(filter)));
        $.each(filter, function (key, value) {
            setElementValue($("[filter='" + key + "']"), value);
            let elem = $('[m_filter="' + key + '"]');
            if (elem.length > 0) {
                setElementValue(elem, value);
                if (elem.is("a") || elem.is("button")) {
                    let filterButton = $('[m_filter="' + key + '"][m_filter_value="' + value + '"]');
                    filterButton.addClass('activeTabMenu activeSortMenu');
                }
            }
        });
    }
}

function handleMenuFilter(e) {
    e.preventDefault();
    let elem = $(this);
    let filterKey = elem.attr('m_filter');
    let filterValue = elem.is("selector") ? elem.value() : elem.attr('m_filter_value');
    let filterURL = getURLQueryParameter('filter');
    let filter = filterURL ? JSON.parse(atob(decodeURIComponent(filterURL))) : {};
    if (filterValue !== undefined) {
        filter[filterKey] = filterValue;
    }
    let filterString = btoa(JSON.stringify(filter));
    setURLQueryParameter('filter', filterString);
    location.reload();
}

$(document).on('change', 'selector[m_filter]', handleMenuFilter);
$(document).on('click', 'a[m_filter]', handleMenuFilter);

$(document).ready(function () {
    setViewMode();
    initializeSearchAndFilter();
});

$("[search_button]").on("click", function (e) {
    e.preventDefault();
    let search = {};
    let searchKey = $("[search_key]");
    const key = searchKey.is("selector") ? searchKey.value() : searchKey.val();
    let value = $("[search_value]").val().trim();
    if (key !== "" && value !== "") {
        search[key] = value;
        search = btoa(JSON.stringify(search));
        setURLQueryParameter('search', search);
    } else {
        removeURLQueryParameter('search');
    }
    location.reload();
});
$('.filterBtn').on("click",function () {
    $(".dataFilter").addClass("dataFilterIntro");
});
$('.dataFilter .popupWindowClose,#cancelFilterBtn').on("click",function () {
    $(".dataFilter").removeClass("dataFilterIntro");
});

$("[apply_filter_button]").on("click", function (e) {
    e.preventDefault();
    let filter = {};
    $("[filter]").each(function () {
        const elem = $(this);
        let value = elem.is("selector") ? elem.value() : elem.val();
        if (elem.is('[date_filter]') && value === 'custom') {
            value = elem.attr('custom_date_range');
        }
        if (value !== "" && value !== null) {
            filter[elem.attr('filter')] = value;
        }
    });
    if (!$.isEmptyObject(filter)) {
        filter = btoa(JSON.stringify(filter));
        setURLQueryParameter('filter', filter);
    } else {
        removeURLQueryParameter('filter');
    }
    location.reload();
});

/**
 *----------------------------------------------- End of Filter and Search Section -----------------------------------------------
 **/
/**
 * +++++++++++++++++++++++++ custom date filter view section +++++++++++++++++++++++++
 **/


$(function () {
    let customDatePickerElement = $("[custom_date_range_picker]");
    let customDatePickerOptions = {
        locale: {
            format: 'YYYY/MM/DD',
        }
    }
    customDatePickerElement.daterangepicker(customDatePickerOptions);
});
$(document).on('change', '[date_filter]', function (e) {
    let period = $(this).value();
    console.log(period);
    if (period === 'custom') {
        let header = $(this).attr('custom_date_popup_header_data');
        let popUp = $('[custom_date_filter_popup]');
        let filter = $(this).closest('.inputDiv').find('[filter]').attr('filter');
        popUp.find('[custom_date_filter_popup_input_hidden]').val(filter);
        popUp.find('[custom_date_popup_header]').text(header);
        popUp.addClass('popupIntro');
    }
});
$(document).on("click", "[custom_date_filter_popup_submit]", function (e) {
    e.preventDefault();
    let date = $("[custom_date_filter_popup_input]").val();
    console.log(date, "custom_date_filter_popup_submit");
    let filterElem = $('[custom_date_filter_popup_input_hidden]').val();
    console.log(filterElem);
    filterElem = $('[filter="' + filterElem + '"]');
    let value = filterElem.attr('date_range_type');
    filterElem.attr('custom_date_range', date);
    console.log(filterElem);
    $('[custom_date_filter_popup]').removeClass('popupIntro');
});

$(document).on("click", "[custom_date_filter_popup_close]", function (e) {
    e.preventDefault();
    let filterElem = $('[custom_date_filter_popup_input_hidden]').val();
    filterElem = $('[filter="' + filterElem + '"]');
    filterElem.value('');
    $('[custom_date_filter_popup]').removeClass('popupIntro');
});

/**
 * ----------------------------------------------- End of custom date filter Section -----------------------------------------------
 **/

/**
 * +++++++++++++++++++++++++ pagination section +++++++++++++++++++++++++
 * */

$("[pagination_page_button]").on("click", function (e) {
    e.preventDefault();
    const page = $(this).attr('page');
    setURLQueryParameter('page', page);
    location.reload();
});
$("[pagination_nav_button]").on("click", function (e) {
    e.preventDefault();
    const dir = $(this).attr("dir");
    let page = parseInt(getURLQueryParameter('page'));
    if (page == null) {
        page = 1;
    }
    if (dir === 'prev') {
        page = page - 1;
    }
    if (dir === 'next') {
        page = page + 1;
    }
    setURLQueryParameter('page', page);
    location.reload();
});
$("[pagination_limit_set_select]").on("change", function () {
    setURLQueryParameter('limit', $(this).val());
    location.reload();
});
/**
 * ----------------------------------------------- End of Pagination Section -----------------------------------------------
 **/

/**
 * +++++++++++++++++++++++++ view switch section +++++++++++++++++++++++++
 * */
$(document).on('click', '[view_switch]', function (e) {
    e.preventDefault();
    let mode = $(this).attr('view_switch');
    localStorage.setItem('view-mode', mode);
    $('[view_switch]').removeClass("activeSwitch");
    $(this).addClass("activeSwitch");
    $('[view_section]').hide();
    removeAllListItemsSelection();
    if (mode === 'card') {
        $('[view_section="card"]').css({"display": "flex"});
    } else {
        $('[view_section="' + mode + '"]').show();
    }
});

function setViewMode() {
    let viewMode = localStorage.getItem('view-mode');
    if (viewMode == null) {
        viewMode = 'table';
    }
    $('[view_switch="' + viewMode + '"]').click();
}

/**
 * ----------------------------------------------- End of View switch Section -----------------------------------------------
 **/
/**
 * +++++++++++++++++++++++++ row detail view section +++++++++++++++++++++++++
 * */

let clickTimeoutForTableRowViewDetailsFunction;

$('[view_details_about_table_row]').on('click', function (e) {
    e.preventDefault();
    clearTimeout(clickTimeoutForTableRowViewDetailsFunction);
    clickTimeoutForTableRowViewDetailsFunction = setTimeout(() => {
        // Single click action
    }, 300);
});

$('[view_details_about_table_row]').on('dblclick', function (e) {
    e.preventDefault();
    clearTimeout(clickTimeoutForTableRowViewDetailsFunction);
    let href = $(this).attr('href');
    window.open(href, '_blank');
});

/**
 * ----------------------------------------------- End of row detail view Section -----------------------------------------------
 **/
/**
 * +++++++++++++++++++++++++ list item select section +++++++++++++++++++++++++
 * */
function toggleListItemSelection(checkbox) {
    let tr = checkbox.closest('tr');
    if (checkbox.is(':checked')) {
        tr.addClass("activeRow");
    } else {
        tr.removeClass("activeRow");
    }
}

function updateMultiActionNav() {
    let noneChecked = $("[list_items_select_check_box]:checked").length === 0;
    if (noneChecked) {
        $(".multiActionNav").removeClass("multiActionNavIntro");
    } else {
        $(".multiActionNav").addClass("multiActionNavIntro");
    }
}

function removeAllListItemsSelection() {
    $("[list_items_select_check_box]").each(function () {
        $(this).prop('checked', false);
    });
    updateMultiActionNav();
}


function updatedSelectedRowsCount() {
    let checkedCount = $("[list_items_select_check_box]:checked").length;
    $("[selected_rows_count]").text(checkedCount);
}

$(document).ready(function () {
    $("[list_items_select_check_box]").on("change, click",
        function (e) {
            e.preventDefault();
            toggleListItemSelection($(this));
            updateMultiActionNav();
        });
    $("[select_all_list_items]").on("change", function () {
        let isChecked = this.checked;
        /* select [view_section] not hidden */
        let viewSection = $("[view_section]:not([style*='display: none'])");
        viewSection.find("[list_items_select_check_box]").each(function () {
            if (isChecked) {
                $(this).prop("checked", true).trigger('change');
            } else {
                $(this).prop("checked", false).trigger('change');
            }
        });
        updatedSelectedRowsCount();
        updateMultiActionNav();
    });
});
/**
 * ----------------------------------------------- End of list item select Section -----------------------------------------------
 **/
/**
 * +++++++++++++++++++++++++ show and hide table columns section +++++++++++++++++++++++++
 * */
$(document).on('click', '[column_show_hide_checkBox]', function () {
    let index = $(this).attr('index');
    let checked = $(this).prop('checked');
    console.log(index);
    if (checked) {
        $(`.tableDiv table th:nth-child(${index})`).show();
        $(`.tableDiv table td:nth-child(${index})`).show();
    } else {
        $(`.tableDiv table th:nth-child(${index})`).hide();
        $(`.tableDiv table td:nth-child(${index})`).hide();
    }
});
/**
 * ----------------------------------------------- End of show and hide table columns Section -----------------------------------------------
 **/
/**
 * +++++++++++++++++++++++++ enable_view_page_editing section+++++++++++++++++++++++++
 * */
$('[enable_editing_in_view_page]').on("click", function () {
    $("[editable_section]").removeAttr("readonly");
    $("[view_page_edit_time_show_section]").css("display", "flex");
    $("[view_page_edit_time_hide_section]").hide(100);
});

$('[disable_editing_in_view_page]').on("click", function () {
    $("[editable_section]").attr('readonly', 'readonly');
    $("[view_page_edit_time_show_section]").hide(100);
    $("[view_page_edit_time_hide_section]").show(100);
});
/**
 * ----------------------------------------------- End of enable_view_page_editing Section -----------------------------------------------
 **/

/**
 * +++++++++++++++++++++++++ select rows section +++++++++++++++++++++++++
 * */
$("[row_check_box]").on("change", function (e) {
    e.preventDefault();
    if ($(this).is(':checked')) {
        $("[multi_row_action_menu]").addClass("multiActionNavIntro");
    } else {
        $("[multi_row_action_menu]").removeClass("multiActionNavIntro");
    }
});


$("[select_all_rows]").on("change", function (e) {
    if ($(this).is(':checked')) {
        $("[row_check_box]").each(function () {
            $(this).prop('checked', true);
        });
        $("[multi_row_action_menu]").addClass("multiActionNavIntro");
    } else {
        $("[row_check_box]").each(function () {
            $(this).prop('checked', false);
        });
        $("[multi_row_action_menu]").removeClass("multiActionNavIntro");
    }
});
/**
 * ----------------------------------------------- End of select_rows Section -----------------------------------------------
 **/

/**
 * +++++++++++++++++++++++++ switch view action +++++++++++++++++++++++++
 * */
$(function() {
    $('.switchViewBtn').click(function(){
        $("body").addClass("bodyIntro");
        $(".switchViewBtn .moreOptionView").addClass("popupIntro");
    });
});
$(document).on('click', '[view_popup_close]',function (e) {
    e.preventDefault();
    $("body").removeClass("bodyIntro");
    $(".switchViewBtn .moreOptionView").removeClass("popupIntro");
});

$(document).on('click', '[view_switch]',function (e) {
    e.preventDefault();
    let mode = $(this).attr('view_switch');
    console.log('------------------',mode,'----------------');
    localStorage.setItem('view-mode', mode);
    $("body").removeClass("bodyIntro");
    $(".switchViewBtn .moreOptionView").removeClass("popupIntro");
    $('[view_switch]').removeClass("activeSwitch");
    $(this).addClass("activeSwitch");
    $('[view_section]').hide();
    if(mode == 'card'){
        $('[view_section="card"]').css({"display": "flex"});
    }else{
        $('[view_section="'+mode+'"]').show();
    }
});

function setViewMode() {
    let viewMode = localStorage.getItem('view-mode');
    console.log(viewMode);
    console.log($('[view_switch="'+viewMode+'"]'));
    $('[view_switch="'+viewMode+'"]').click();
}

/**
 * ----------------------------------------------- End of switch view action Section -----------------------------------------------
 **/

/**
 * +++++++++++++++++++++++++ Data Card Menu Click +++++++++++++++++++++++++
 */
$(function() {
    $('.cardMenuMoreIcon').on("click", function(event) {
        $(this).closest('.moreOptions').addClass("moreOptionsIntro");
        if (!$(event.target).closest('.moreOptions').length) {
            $('.moreOptionsIntro').removeClass("moreOptionsIntro");
        }
    });
    $('.cardMenuCloseIcon').on("click",function () {
        $(this).closest('.moreOptions').removeClass("moreOptionsIntro");
    });
});

/**
 * ----------------------------------------------- End of Data Card Menu Click Section -----------------------------------------------
 **/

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

/**
 * -----------------------------------------------  Contact Copy -----------------------------------------------
 */

$(".contactCopy").on('click', function (e) {
    e.preventDefault();
    let copyText = $(this).attr('data_copy');
    navigator.clipboard.writeText(copyText);
});

/**
 * ----------------------------------------------- End of contact copy Section -----------------------------------------------
 **/

/**
 * -------------------------------------- Export Section --------------------------------------
 */
 
$("[export_to_excel_button]").on("click", function (e) {
    e.preventDefault();
    let selectedColumns = [];
    $("[export_to_excel_checkbox]:checked").each(function () {
        selectedColumns.push($(this).val());
    });
    if(selectedColumns.length == 0){
        notify("error","Error!","Please select at least one column");
        return false;
    }
    console.log(selectedColumns);
    let filter = getURLQueryParameter("filter");
    let search = getURLQueryParameter("search");
    let page = getURLQueryParameter("page");
    window.open(baseURL+"/export-to-excel?selectedColumns=" + btoa(JSON.stringify(selectedColumns)) + "&filter=" +filter+ "&search=" +search + "&page=" + page, '_blank');
});
$("[export_to_excel_select_all]").on("change", function (e) {
    let isChecked = $(this).is(":checked");
    if(isChecked){
        $("[export_data_section] input").prop("checked", true);
    }else{
        $("[export_data_section] input").prop("checked", false);
    }
});

/**
 * -------------------------------------- End of Export Section --------------------------------------
 */