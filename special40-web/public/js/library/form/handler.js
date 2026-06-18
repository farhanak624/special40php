function formatData(data, type) {
    try {
        if (type === 'int') {
            return parseInt(data);
        } else if (type === 'bool') {
            return JSON.parse(data);
        } else if (type === 'float') {
            return parseFloat(data);
        }else {
            return data;
        }
    } catch (err) {
        console.log(err.message);
        return data;
    }
}

function getFormData(selector, fieldNameSelector = "id") {
    let formData = {};
    resetMessageBoxes();
    $(selector).each(function () {
        let elem = $(this);
        const field = elem.attr(fieldNameSelector);
        validateElement(elem,field);
        let dataType = elem.attr("data_type");
        if (elem.attr("type") === 'checkbox' || elem.attr("type") === 'radio') {
            if (!$(elem).is(":checked")) {
                return;
            }
        }
        if (dataType === undefined || dataType == null) {
            dataType = "";
        }
        let rawData = getValueFromElement(elem);
        let data = formatData(rawData, dataType);

        if (hasAttr(elem, 'array_of_objects')) {
            if(data === '' || data == null || data.length === 0){
                return;
            }
            const arrVal = $(this).attr('array_of_objects');
            if (typeof formData[arrVal] === 'undefined') {
                formData[arrVal] = [];
            }
            let objectExists = false;
            for (let i = 0; i < formData[arrVal].length; i++) {
                if (formData[arrVal][i][field] === undefined) {
                    formData[arrVal][i][field] = data;
                    objectExists = true;
                    break;
                }
            }
            if (!objectExists) {
                let newObject = {};
                newObject[field] = data;
                formData[arrVal].push(newObject);
            }
        } else if (hasAttr(elem, 'array')) {
            const arrVal = $(this).attr('array');
            if (dataType === 'array') {
                if (typeof formData[arrVal] === 'undefined') {
                    formData[arrVal] = {};
                }
                if (typeof formData[arrVal][field] === 'undefined') {
                    formData[arrVal][field] = [];
                }
                formData[arrVal][field].push(data);
            } else if (dataType === 'object') {
                let key = elem.attr('object_key');
                if (typeof formData[arrVal] === 'undefined') {
                    formData[arrVal] = {};
                }
                if (typeof formData[arrVal][field] === 'undefined') {
                    formData[arrVal][key] = {};
                }
                formData[arrVal][key][field] = data;
            }
        } else if (hasAttr(elem, 'object')) {
            const key = $(this).attr('object');
            if (dataType === 'object') {
                let objectKey = elem.attr('object_key');
                if (typeof formData[key] === 'undefined') {
                    formData[key] = {};
                }
                if (typeof formData[key][objectKey] === 'undefined') {
                    formData[key][objectKey] = {};
                }
                formData[key][objectKey][field] = data;
            } else {
                if (typeof formData[key] === 'undefined') {
                    formData[key] = {};
                }
                formData[key][field] = data;
            }
        } else {
            if (dataType === 'array') {
                if (typeof formData[field] === 'undefined') {
                    formData[field] = [];
                }
                if (data != null) {
                    formData[field].push(data);
                }
            } else {
                if (data != null) {
                    formData[field] = data;
                }
            }
        }
    });
    return formData;
}