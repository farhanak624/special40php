let editor = new MediumEditor('#contentEditableDiv', {
    toolbar: {
        allowMultiParagraphSelection: true,
        buttons: ['bold',
            'italic',
            'underline',
            'anchor',
            'h2',
            'h3',
            'h4',
            'h5',
            'image',
            'unorderedlist',
            'orderedlist',
            'table',
            'quote'
        ],

        diffLeft: 0,
        diffTop: -10,
        firstButtonClass: 'medium-editor-button-first',
        lastButtonClass: 'medium-editor-button-last',
        relativeContainer: null,
        standardizeSelectionStart: false,
        static: false,
        /* options which only apply when static is true */
        align: 'center',
        sticky: false,
        updateOnEmptySelection: true
    },
    paste:{
        cleanPastedHTML: false,
        forcePlainText: false,
    },
});
document.getElementById("contentEditableDiv").addEventListener('paste', function (e) {
    e.preventDefault();
    let clipboardData = (e.clipboardData || window.clipboardData);
    let pastedData = clipboardData.getData('text/html') || clipboardData.getData('text/plain');
    editor.pasteHTML(pastedData);
});
/*
contentEditableDiv.addEventListener('paste', function (e) {
    e.preventDefault();
    var text = (e.originalEvent || e).clipboardData.getData('text');
    var options = {
        forcePlainText: false,
        cleanPastedHTML: false
    };
    editor.pasteHTML(text, options);
});

function CustomHtml(options) {
    this.button = document.createElement('button');
    this.button.className = 'medium-editor-action';
    this.button.innerText = options.buttonText || '</>';
    this.button.onclick = this.onClick.bind(this);
    this.options = options;
    this.insertHtmlAtCaret = function (html) {
        var sel,
                range;
        if (window.getSelection) {
            sel = window.getSelection();
            if (sel.getRangeAt && sel.rangeCount) {
                range = sel.getRangeAt(0);
                range.deleteContents();
                var el = document.createElement('div');
                el.innerHTML = html;
                var frag = document.createDocumentFragment(),
                        node,
                        lastNode;
                while ((node = el.firstChild)) {
                    lastNode = frag.appendChild(node);
                }
                range.insertNode(frag);
                if (lastNode) {
                    range = range.cloneRange();
                    range.setStartAfter(lastNode);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                }
            }
        } else if (document.selection && document.selection.type != 'Control') {
            document.selection.createRange().pasteHTML(html);
        }
    };
}

CustomHtml.prototype.onClick = function () {
    this.insertHtmlAtCaret(this.options.htmlToInsert);
};

CustomHtml.prototype.getButton = function () {
    return this.button;
};

 */
var elementForImage,
        srcForImage,
        classForImage;
$("#contentEditableDiv").delegate("img", "dblclick", function (e) {
    srcForImage = "";
    classForImage = "";
    var widthForImage = "";
    var linkForImage = "";
    var alignForImage = "";
    elementForImage = $(this);
    srcForImage = elementForImage.attr('src');
    classForImage = elementForImage.attr('class');
    if (elementForImage.css('width') != null) {
        widthForImage = elementForImage[0].style.width;
        widthForImage = widthForImage.substring(0, widthForImage.length - 1);
        // widthForImage = (widthForImage/700)*100;
    }
    if (elementForImage.parent('.commonImageConatiner').length > 0) {
        elementForImage = $(this).closest(".commonImageConatiner");
        if (elementForImage.css('justify-content') != null) {
            alignForImage = elementForImage.css("justify-content");
        }
        if (elementForImage.parent('a').length > 0) {
            elementForImage = $(this).closest("a");
            linkForImage = elementForImage.attr("href");
        }
    }
    if (widthForImage != "") {
        $("#imageEditCollectModelWidth").val(widthForImage);
    }
    $("#imageEditCollectModelAlign").val(alignForImage);
    $("#imageEditCollectModelLink").val(linkForImage);
    $("#imageEditCollectModel").css('display', 'flex');
});
$("#imageEditCollectModelClose").on('click', function () {
    $("#imageEditCollectModel").hide();
})
$("#imageEditCollectModelDelete").on('click', function () {
    elementForImage.remove()
    $("#imageEditCollectModel").hide();
})

$("#imageEditCollectModelBt").on('click', function (e) {
    e.preventDefault();
    var link = $("#imageEditCollectModelLink").val();
    var width = $("#imageEditCollectModelWidth").val();
    var alt = $("#imageEditCollectModelAlt").val();
    var align = $("#imageEditCollectModelAlign").val();
    var style = "";
    //var html = "<img src='" + srcForImage + "' class='" + classForImage + "' style='" + style + "'/>";
    var html = "";
    var style = "";
    if (width != "") {
        style = "width:" + width + '%';
    }
    html = "<img src='" + srcForImage + "' alt='"+alt+"' class='" + classForImage + "' style='" + style + "'/>";
    if (align != "") {
        if (align == 'center') {
            html = "<div class='commonImageConatiner' style='display:flex;justify-content:center;align-items: center;'>" + html + "</div>"
        } else {
            html = "<div class='commonImageConatiner' style='display:flex;justify-content:left;align-items: center;'>" + html + "</div>"
        }
    }
    if (link != "") {
        elementForImage.replaceWith("<a href='" + link + "'>" + html + "</a>");
        $("#imageEditCollectModel").hide();
    } else {
        if (align != "") {
            elementForImage.replaceWith(html);
        } else {
            elementForImage.replaceWith("<div class='commonImageConatiner'>" + html + "</div>");
        }
        $("#imageEditCollectModel").hide();
    }

});
