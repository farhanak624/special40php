function thumbnailImageAndContentUpload(data, multipartFormData) {
    let image = $("#blogCardThumbnailImage")[0].files[0];
    let formData = new FormData();
    formData.append("image", image);
    data = data.data;
    //data['content'] = editor.getContent();
    data['content'] = $("[article_container]").trumbowyg('html');
    data['highlights'] = $("[article_highlights]").trumbowyg('html');
    formData.append("data", JSON.stringify(data));
    return formData;
}
function redirectToEditPage(data) {
    location.href = '/blogs/edit?id=' + data.data;
}
$(document).on("change","[blogCardThumbnailImage]",function (e) {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            $("[blogCardThumbnailImagePreview]").attr("src", e.target.result);
        };
        reader.readAsDataURL(this.files[0]);
    }
});

$(document).on('click',"[blog_url_generate]",function (e) {
    e.preventDefault();
    let title = $("[blog_title]").val();
    if(title === ""){
        notify("error","Error!","Please enter title first");
        return;
    }
    title = title.replace(/[^a-zA-Z0-9 ]/g, "");
    title = title.replace(/\s+/g, '-').toLowerCase();
    $("[blog_url_input]").val(title);
    $("[blog_url_check]").trigger('click');
});

$(document).on('click',"[blog_url_check]",function (e) {
    e.preventDefault();
    let url = $("[blog_url_input]").val();
    if (url !== "") {
        $.post("/blogs/checkURL", {url: url}).done(function (result) {
            console.log(result);
            processAjaxReturnData(result, {
                success: function (data) {
                    console.log(data)
                    if (data == "not_available") {
                        notify("error", "Error!", "URL Exists, Please use another");
                        $("#url").focus();
                    }else{
                        notify("success", "Success!", "URL Available");
                    }
                }
            });
        });
    }
});

function uploadData(mode) {
    let data = getFormData('[update_input]', 'update_input');
    data['updateMode'] = mode;
    /*data['content'] = editor.getContent();*/
    data['content'] = $("[article_container]").trumbowyg('html');
    data['highlights'] = $("[article_highlights]").trumbowyg('html');
    let formData = new FormData();
    formData.append('data', JSON.stringify(data));
    formData.append('id', window['articleId']);
    let thumbnail = $("[blogCardThumbnailImage]");
    if (thumbnail[0].files[0]) {
        formData.append('thumbnail', thumbnail[0].files[0]);
    }

    $.ajax({
        url: "/blogs/update",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (result) {
            console.log(result);
            processAjaxReturnData(result, {
                success: function (data) {
                    console.log(data);
                    if (mode === 'publish') {
                        notify('success', 'Success', 'Article published');
                    } else if (mode === 'save') {
                        notify('success', 'Success', 'Article saved');
                    }
                }
            });
        }
    });
}
/*function uploadData(mode) {
    let data = getFormData('[update_input]', 'update_input');
    data['updateMode'] = mode;
    data['content'] = editor.getContent();
    let formData = new FormData();
    formData.append('data', JSON.stringify(data));
    formData.append('id',  window['articleId'] );
    let thumbnail = $("[blogCardThumbnailImage]");
    if(thumbnail[0].files[0]){
        formData.append('thumbnail',thumbnail[0].files[0]);
    }
    $.post("/blogs/update", formData).done(function (result) {
        console.log(result);
        processAjaxReturnData(result, {
            success: function (data) {
                console.log(data)
                if (mode === 'publish') {
                    notify('success', 'Success', 'Article published');
                } else if (mode === 'save') {
                    notify('success', 'Success', 'Article saved');
                }
            }
        });
    });
    /!*post({
        url: '/blogs/update',
        data: form,
        success: uploadSuccess
    })*!/


   /!* post(null,'/blogs/update', form,  true, function (data) {
        if (mode === 'publish') {
            notify('success', 'Success', 'Article published');
        } else if (mode === 'save') {
            notify('success', 'Success', 'Article saved');
        }
    });*!/
}*/

function changeStatus(status) {
    let statusText = 'delete';
    if (status == 'withdrawn') {
        statusText = 'withdraw';
    }
    let check = confirm('Are you sure you want to ' + statusText + ' this blog?');
    if (check) {
        axios({
            method: 'post',
            url: baseURL + '/changeStatus',
            data: {
                id:  window['articleId'] ,
                status: status
            }
        }).then(function (response) {
            processAjaxReturnData(response.data, {
                success: function (data) {
                    location.href = '/blogs';
                }
            });
        }).catch(function (error) {
            console.log(error);
        });
    }
}

function loadContent(mode) {
    let check = confirm('Are you sure you want to load last ' + mode + ' content?');
    url = baseURL + '/loadLastSavedData';
    if (mode == 'published') {
        url = baseURL + '/loadLastPublishedData';
    }
    if (check) {
        axios({
            method: 'post',
            url: url,
            data: {
                id:  window['articleId'] ,
            }
        }).then(function (response) {
            processAjaxReturnData(response.data, {
                success: function (data) {
                    //editor.setContent(data);
                    $("[article_highlights]").trumbowyg('html',data['highlights']);
                    $("[article_container]").trumbowyg('html',data['content']);
                    notify('success', 'Success', 'Content loaded');
                }
            });
        }).catch(function (error) {
            console.log(error);
        });
    }
}

$(document).on('click',"[save_blog_button]", function (e) {
    e.preventDefault();
    uploadData('save');
});

$(document).on('click',"[publish_blog_button]", function (e) {
    e.preventDefault();
    uploadData('publish');
});

$(document).on('click',"[delete_blog_button]", function (e) {
    e.preventDefault();
    changeStatus('deleted');
})
$(document).on('click', "[withdraw_blog_button]",function (e) {
    e.preventDefault();
    changeStatus('withdrawn');
});

$(document).on("click", "[load_published_data_button]",function (e) {
    e.preventDefault();
    loadContent('published');
});

$(document).on("click","[load_saved_data_button]", function (e) {
    e.preventDefault();
    loadContent('saved');
});



$(function () {
    $('.blogMenuIcon').click(function () {
        $(".contentEditorSection").toggleClass("contentEditorSectionIntro");
    });
    $('.editorBtnDiv .moreBtn').click(function () {
        $(".editorBtnDiv .partialDataUpdatePopup").addClass("popupIntro");
    });
    $('.editorBtnDiv .moreBtn .popupWindowClose').click(function () {
        $(".editorBtnDiv .partialDataUpdatePopup").removeClass("popupIntro");
    });
});