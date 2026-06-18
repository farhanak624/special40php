/*Dropdown Function*/
    $(document).on('click', ".dropBox", function(e) {
        e.preventDefault();
        let dropBox = $(this);
        let dropSection = dropBox.closest('.dropSection');
        dropSection.find('.dropContent').slideUp();
        /* $(".dropBox").removeClass("activeDropBox");*/
        let dropContent = dropBox.closest(".dropList").find(".dropContent");
        dropContent.slideUp();
        if (dropBox.find(".dropAdd").is(":hidden")) {
            dropBox.find(".dropRemove").hide();
            dropBox.find(".dropAdd").show();
        } else {
            dropBox.find(".dropRemove").show();
            dropBox.find(".dropAdd").hide();
            let dropContent = dropBox.closest(".dropList").find(".dropContent");
            dropContent = dropContent.not(dropContent.find(".dropContent"));
            /* select child dropContent */
            dropContent.slideDown();
            /*let childDropContent = dropContent.find(".dropContent");
            childDropContent.slideUp(0);*/
        }
});