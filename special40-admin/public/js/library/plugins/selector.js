(function ($) {
    $.fn.selector = function () {
        this.each(function () {
            const $selector = $(this);
            const $selected = $selector.find('selected');
            const $options = $selector.find('options');
            const $placeholder = $selector.attr('placeholder');
            const $searchBar = $options.find('input');
            let $selectedItemContainer = $selected.find('items');

            /*
                        function showOptions() {
                            let optionsMaxHeight = $options.css('max-height');
                            optionsMaxHeight = parseInt(optionsMaxHeight.replace('px', ''));
                            let optionsHeight = $options[0].scrollHeight;
                            if (optionsHeight < optionsMaxHeight) {
                                optionsMaxHeight = optionsHeight;
                            }
                            $selector.addClass("selectorIntro");
                            $options.css('height', optionsMaxHeight);
                            let selectorHeight = $selector.find('selected').outerHeight();
                            $options.css('top', selectorHeight + 'px');
                            let optionsTop = $selector.offset().top;
                            let windowHeight = $(window).height();
                            let optionsBottom = optionsTop + optionsMaxHeight;
                            if (optionsBottom > windowHeight) {
                                let top = -optionsMaxHeight;
                                if (optionsTop + top < 0) {
                                    top = -optionsTop;
                                    top = top + 100;
                                }
                                $options.css('top', `${top}px`);
                            }
                            if (optionsHeight > optionsMaxHeight) {
                                $options.css('overflow-y', 'auto');
                            }
                        }
            */
            function showOptions() {
                let optionsMaxHeight = $options.css('max-height');
                optionsMaxHeight = parseInt(optionsMaxHeight.replace('px', ''));
                let optionsHeight = $options[0].scrollHeight;
                if (optionsHeight < optionsMaxHeight) {
                    optionsMaxHeight = optionsHeight;
                }
                $selector.addClass("selectorIntro");
                $options.css('height', optionsMaxHeight);
                let selectorHeight = $selector.find('selected').outerHeight();
                $options.css('top', selectorHeight + 'px');
                let optionsTop = $selector.offset().top;
                let windowHeight = $(window).height();
                let optionsBottom = optionsTop + optionsMaxHeight;
                if (optionsBottom > windowHeight) {
                    let top = -optionsMaxHeight;
                    if (optionsTop + top < 0) {
                        top = -optionsTop;
                        top = top + 100;
                    }
                    $options.css('top', `${top}px`);
                }
                if (optionsHeight > optionsMaxHeight) {
                    $options.css('overflow-y', 'auto');
                }
            }
            function hideOptions() {
                $options.css('height', 0);
                $selector.removeClass("selectorIntro");
            }

            function handleItemClick(e) {
                e.stopPropagation();
                if (e.target !== this) {
                    $(this).closest('item').trigger('click');
                }
                $selectedItemContainer.empty();
                let $options = $selector.find('options');
                $options.find('item').removeClass('selectedItem');
                let checkBox = $(this).find('input');
                checkBox.prop("checked", true);
                if ($selector.is('[multi]')) {
                    const $selectedItems = $options.find('item input:checked');
                    $selectedItems.each(function () {
                        const $item = $(this).parent();
                        $item.addClass('selectedItem');
                        const value = $item.attr('value');
                        let html = $item.html();
                        html = html.replace(/<input[^>]*>/g, '');
                        html += `<span remove_multiple_select_item>&times;</span>`;
                        $selectedItemContainer.append(`<item value="${value}" multiple_select_item>${html}</item>`);
                    });
                } else {
                    const $selectedItem = $(this);
                    $selectedItem.addClass('selectedItem');
                    const value = $selectedItem.attr('value');
                    const html = $selectedItem.html();
                    $selectedItemContainer.append(`<item value="${value}">${html}</item>`);
                }
                if (!$selector.is('[multi]')) {
                    $selector.removeClass('open');
                    hideOptions();
                }
                $selector.trigger('change');
            }


            if ($selector.is('[value]')) {
                $selector.value($selector.attr('value'));
                $selector.trigger('change');
            }

            function handleItemCloseClick(e) {
                e.stopPropagation();
                const $selectedItem = $(this).parent();
                const value = $selectedItem.attr('value');
                $selectedItem.remove();
                let selectedItems = $selectedItemContainer.find('item');
                if (selectedItems.length === 0) {
                    $selectedItemContainer.html(`<item>${$placeholder}</item>`);
                }
                const $optionItem = $options.find(`item[value="${value}"]`);
                $optionItem.find('input').prop("checked", false);
                $optionItem.removeClass('selectedItem');
                $selector.trigger('change');
            }

            if ($placeholder) {
                $selectedItemContainer.html(`<item>${$placeholder}</item>`);
            }
            $selected.on('click', function (e) {
                /*if (e.target !== this) {
                    $(this).closest('selected').trigger('click');
                }*/
                $selector.toggleClass('open');
                if ($selector.hasClass('open')) {
                    showOptions();
                } else {
                    hideOptions();
                }
            });
            $(document).on('click', function (e) {
                let parents = $(e.target).parents();
                let isSelector = false;
                parents.each(function () {
                    if ($(this).is($selector)) {
                        isSelector = true;
                    }
                });
                if (!isSelector) {
                    $selector.removeClass('open');
                    hideOptions();
                }
            });
            $searchBar.on('keydown', function (e) {
                if (e.keyCode === 13) {
                    return false;
                }
                const $searchText = $(this).val().toLowerCase();
                $options.find('item').each(function () {
                    const $item = $(this);
                    const text = $item.text().toLowerCase();
                    if (text.indexOf($searchText) === -1) {
                        $item.hide();
                    } else {
                        $item.show();
                    }
                });
            });

            /*if ($selector.is('[tags]')) {
                $searchBar.on('keyup', function (e) {
                    e.preventDefault();
                    if (e.keyCode === 13) {
                        const $searchText = $(this).val();
                        if ($searchText) {
                            $selector.value($searchText);
                            $selector.trigger('change');
                            $options.find('item').each(function () {
                                $(this).show();
                            });
                            $(this).val('');
                            //$selector.value($searchText).trigger('change');
                        }
                    }
                });
            }*/
            if ($selector.is('[tags]')) {
                $searchBar.on('keyup', function (e) {
                    e.preventDefault();
                    if (e.keyCode === 13) {
                        const $searchText = $(this).val();
                        if ($searchText) {
                            if($selector.is('[multi]')){
                                $selectedValues = $selector.value();
                                $.each($selectedValues, function (index, value) {
                                    if(value === undefined){
                                        delete $selectedValues[index];
                                    }
                                });
                                if($selectedValues == null){
                                    $selectedValues = [];
                                }
                                console.log($selectedValues);
                                $selectedValues.push($searchText);
                                console.log($selectedValues);
                                $selector.value($selectedValues);
                            }else{
                                $selector.value($searchText);
                            }
                            $selector.trigger('change');
                            $options.find('item').each(function () {
                                $(this).show();
                            });
                            $(this).val('');
                            //$selector.value($searchText).trigger('change');
                        }
                    }
                });
            }

            if ($selector.is('[hover_drop_down]')) {
                $selector.on('mouseenter', showOptions);
                $selector.on('mouseleave', hideOptions);
            }
            $selected.on('click', 'item', function (e) {
                e.stopPropagation();
                $(this).closest('selected').trigger('click');
            });
            if ($selector.is('[multi]')) {
                $options.find('item').each(function () {
                    const $item = $(this);
                    let html = $item.html();
                    if($item.find('input[type="checkbox"]').length == 0){
                        html += '<input type="checkbox"/>';
                    }
                    $item.html(html);
                });
                $selected.on('click', '[remove_multiple_select_item]', handleItemCloseClick);
            }
            $options.on('click', 'item', handleItemClick);
        });
        return this;
    };

    $.fn.clearAllOptions = function () {
        const $selector = $(this);
        const $options = $selector.find('options');
        $selector.find('items').find('item').remove();
        $options.find('item').remove();
    }
    $.fn.addOptions = function (optionData) {
        const $selector = $(this);
        const $options = $selector.find('options');
        $options.find('item').removeClass('selectedItem');
        if ($options.find('item').length === 0) {
            $selector.find('items').html(`<item>${$selector.attr('placeholder')}</item>`);
        }
        if (typeof optionData !== 'object') {
            return;
        }
        if (Array.isArray(optionData)) {
            $.each(optionData, function (index, value) {
                if (typeof value === 'object') {
                    let [itemValueString, itemContent] = Object.entries(value)[0];
                    addItem($selector, itemValueString,itemContent);
                }else{
                    addItem($selector, value);
                }
            });
        } else {
            $.each(optionData, function (value, content) {
                if (typeof content === 'object') {
                    addHeading($selector, value);
                    if (Array.isArray(content)) {
                        content.forEach(function (itemValue) {
                            if (typeof itemValue === 'object') {
                                let [itemValueString, itemContent] = Object.entries(itemValue)[0];
                                addItem($selector, itemValueString,itemContent);
                            }else{
                                addItem($selector, itemValue);
                            }
                        });
                    } else {
                        $.each(content, function (itemValue, itemContent) {
                            addItem($selector, itemValue, itemContent);
                        });
                    }
                } else {
                    addItem($selector, value, content);
                }
            });
        }
    }

    function addItem($selector, value, content = "") {
        if (content === "") {
            content = value;
        }
        let extraContent = "";
        if (typeof content === 'object') {
            if ('image' in content) {
                extraContent = `<img src="${content['image']}" alt="">`;
            }
            content = content['text'];
        }
        if ($selector.is('[multi]')) {
            content += '<input type="checkbox"/>';
        }
        let $options = $selector.find('options');
        $options.append(`<item value="${value}">${extraContent} ${content}</item>`);
    }

    function addHeading($selector, heading) {
        let $options = $selector.find('options');
        $options.append(`<heading>${heading}</heading>`);
    }


    $.fn.value = function (value, callback = "") {
        const $selector = $(this);
        const $selected = $selector.find('selected');
        const $placeholder = $selector.attr('placeholder');
        const $selectedItemContainer = $selected.find('items');
        const $options = $selector.find('options');
        $options.find('items').removeClass('selectedItem');

        function selectItem(value) {
            const $selectedItem = $options.find(`item[value="${value}"]`);
            let content = $selectedItem.html();
            content = content.replace(/<input[^>]*>/g, '');
            if ($selector.is('[multi]')) {
                content += '<span remove_multiple_select_item>&times;</span>';
                $selectedItem.attr('multiple_select_item');
            }
            $selectedItemContainer.append(`<item value="${value}">${content}</item>`);
            $selectedItem.find('input').prop("checked", true);
            $selectedItem.addClass('selectedItem');
        }


        function setAndSelectValue(value, content = "") {
            let $item = $options.find(`item[value="${value}"]`);
            if ($item.length === 0) {
                addItem($selector, value, content);
            }
            selectItem(value);
        }

        if (value) {
            $options.find('item input').prop("checked", false);
            $selectedItemContainer.empty();
            $options.find('item').removeClass('selectedItem');
            switch (typeof value) {
                case 'object':
                    if (Array.isArray(value)) {
                        value.forEach(function (itemValue) {
                            setAndSelectValue(itemValue);
                        });
                    } else {
                        $.each(value, function (val, content) {
                            if (typeof content === 'object') {
                                addHeading(val);
                                if (Array.isArray(content)) {
                                    content.forEach(function (itemValue) {
                                        setAndSelectValue(itemValue);
                                    });
                                } else {
                                    $.each(content, function (itemValue, itemContent) {
                                        setAndSelectValue(itemValue, itemContent);
                                    });
                                }
                            } else {
                                setAndSelectValue(val, content);
                            }
                        });
                    }
                    break;
                case 'string':
                    if (value === '') {
                        $selectedItemContainer.html(`<item>${$placeholder}</item>`);
                        $options.find('item').removeClass('selectedItem');
                        break;
                    } else {
                        setAndSelectValue(value);
                        break;
                    }
            }
        } else {
            let returnValue = null;
            const $selectedItems = $selectedItemContainer.find('item');
            if ($selectedItems.length === 1) {
                let itemValue = $selectedItems.attr('value');
                if($selector.is('[multi]')){
                    returnValue = [];
                    returnValue.push(itemValue);
                }else{
                    returnValue = itemValue
                }
            } else if ($selectedItems.length > 1) {
                returnValue = [];
                $selectedItems.each(function () {
                    returnValue.push($(this).attr('value'));
                });
            }
            return returnValue;
        }
        if (callback) {
            callback();
        }
    };

    $.fn.change = function (handler) {
        return handler ? this.on('change', handler) : this.trigger('change');
    };
})(jQuery);
if ($('selector').length > 0) {
    $('selector').each(function () {
        let elem = $(this);
        elem.selector();
        if (elem.is('[value]')) {
            elem.value(elem.attr('value'));
            elem.trigger('change')
        }
    });
}
