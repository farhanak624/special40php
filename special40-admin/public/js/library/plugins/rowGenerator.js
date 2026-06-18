/* documentation  for row generator
    * 1. Add row_generator attribute to the parent element of the row
    * 2. Add row_generator_row attribute to the row element
    * 3. Add row_generator_add_row_button attribute to the button that will add a new row
    * 4. Add row_generator_delete_row_button attribute to the button that will delete a row
    * 5. Add row_generator_callback attribute to the button that will add a new row, optional
    * 6. Add row_generator_callback attribute to the button that will delete a row, optional
    * 7. Add row_generator_preserve_value attribute to the input, selector, textarea that you want to preserve the value when a new row is added
 */

$(document).on('click', '[row_generator_add_row_button]', function (e) {
    e.preventDefault();
    let button = $(this);
    let row_generator = button.closest('[row_generator]');
    let newRow = row_generator.find('[row_generator_row]').first().clone();
    let eventFiredRow = button.closest('[row_generator_row]');
    let callback = button.attr('row_generator_callback');
    let radioButtonNameUnique = uniqueid();
    newRow.find('input,selector,textarea').each(function () {
        let elem = $(this);
        let preserveValue = elem.attr('row_generator_preserve_value');
        preserveValue = !(preserveValue === undefined || preserveValue === null);
        let uniqueId = uniqueid();

        if (elem.is('selector')) {
            elem.selector();
            if (!preserveValue) {
                elem.value('');
            }
        } else if (elem.is('input') || elem.is('textarea') || elem.is('select')) {
            if (elem.attr('type') !== 'checkbox' && elem.attr('type') !== 'radio') {
                if (!preserveValue) {
                    elem.val('');
                }
            } else {
                elem.prop('checked', false);
            }
        }
        elem.attr('id', elem.attr('id') + "-" + uniqueId);
        if (elem.attr('type') !== 'radio') {
            elem.attr('name', elem.attr('name') + "-" + uniqueId);
        }else{
            elem.attr('name', elem.attr('name') + "-" + radioButtonNameUnique);
        }
        elem.siblings().attr('for', elem.siblings().attr('for') + "-" + uniqueId);
    });
    eventFiredRow.after(newRow);
    if (callback !== "" && typeof window[callback] === 'function') {
        window[callback](newRow);
    }
});
$(document).on('click', '[row_generator_delete_row_button]', function (e) {
    e.preventDefault();
    let button = $(this);
    let callback = button.attr('row_generator_callback');
    let row = button.closest('[row_generator_row]');
    row.remove();
    if (callback !== "" && typeof window[callback] === 'function') {
        window[callback]();
    }
});