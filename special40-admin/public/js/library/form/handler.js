function formatData(data, type) {
    try {
        if (type === 'int') {
            return parseInt(data);
        } else if (type === 'bool') {
            return JSON.parse(data);
        } else if (type === 'float') {
            return parseFloat(data);
        } else {
            return data;
        }
    } catch (err) {
        console.log(err.message);
        return data;
    }
}


/**
 * Get value from element
 * @param selector
 * @param fieldNameSelector
 * @returns {{}}
 * let formData = getFormData('#myForm [create_input]', 'create_input');
 *
 * <form id="myForm">
 *   <input type="text" create_input="degree" value="Bachelor of Science" array_of_objects="educational_qualifications">
 *   <input type="text" create_input="field_of_study" value="Computer Science" array_of_objects="educational_qualifications">
 *   <input type="text" create_input="university" value="Stanford University" array_of_objects="educational_qualifications">
 *   <input type="text" create_input="graduation_date" value="2018" array_of_objects="educational_qualifications">
 *
 *   <input type="text" create_input="degree" value="Master of Arts" array_of_objects="educational_qualifications">
 *   <input type="text" create_input="field_of_study" value="Business Administration" array_of_objects="educational_qualifications">
 *   <input type="text" create_input="university" value="Harvard University" array_of_objects="educational_qualifications">
 *   <input type="text" create_input="graduation_date" value="2020" array_of_objects="educational_qualifications">
 * </form>
 * Output:
 * {
 *          educational_qualifications: [
 *              {degree: "Bachelor of Science", field_of_study: "Computer Science", university: "Stanford University", graduation_date: "2018"},
 *              {degree: "Master of Arts", field_of_study: "Business Administration", university: "Harvard University", graduation_date: "2020"}
 *          ]
 * }
 * <form id="myForm">
 *   <input type="text" create_input="street" value="123 Main St" object="address" data_type="object">
 *   <input type="text" create_input="city" value="Any town" object="address" data_type="object">
 *   <input type="text" create_input="state" value="CA" object="address" data_type="object">
 *   <input type="text" create_input="zip" value="12345" object="address" data_type="object">
 *
 * </form>

 * Output:
 * {
 *      address: {
 *          street: "123 Main St",
 *          city: "Any town",
 *          state: "CA",
 *          zip: "12345"
 *      }
 * }
 * <form id="myForm">
 *   <input type="text" create_input="street" value="123 Main St" object="address" data_type="object" object_key="shipping_address">
 *   <input type="text" create_input="city" value="Any town" object="address" data_type="object" object_key="shipping_address">
 *   <input type="text" create_input="state" value="CA" object="address" data_type="object" object_key="shipping_address">
 *   <input type="text" create_input="zip" value="12345" object="address" data_type="object" object_key="shipping_address">
 *
 *   <input type="text" create_input="street" value="456 Elm St" object="address" data_type="object" object_key="billing_address">
 *   <input type="text" create_input="city" value="Other town" object="address" data_type="object" object_key="billing_address">
 *   <input type="text" create_input="state" value="NY" array="object" data_type="object" object_key="billing_address">
 *   <input type="text" create_input="zip" value="67890" array="object" data_type="object" object_key="billing_address">
 * </form>
 * Output:
 * {
 *      address: {
 *          shipping_address: {
 *              street: "123 Main St",
 *              city: "Any town",
 *              state: "CA",
 *              zip: "12345"
 *          },
 *          billing_address: {
 *              street: "456 Elm St",
 *              city: "Other town",
 *              state: "NY",
 *              zip: "67890"
 *          }
 *     }
 * }
 * <form id="myForm">
 *   <input type="text" create_input="name" value="John Doe" object="user">
 *   <input type="text" create_input="email" value="john.doe@example.com" object="user">
 *   <input type="text" create_input="address" value="123 Main St" object="user" object_key="contact_info" data_type="object">
 *   <input type="text" create_input="phone" value="123-456-7890" object="user" object_key="contact_info" data_type="object">
 *   <input type="text" create_input="emails" value="s1@s.com" object="user"  data_type="array">
 *   <input type="text" create_input="emails" value="s2@s.com" object="user"  data_type="array">
 * </form>
 * Output:
 * {
 *   user: {
 *     name: "John Doe",
 *     email: "john.doe@example.com",
 *     contact_info: {
 *       address: "123 Main St",
 *       phone: "123-456-7890"
 *     },
 *     emails: ["s1@s.com", "s2@s.com"]
 *   }
 * }
 * <form id="myForm">
 *   <input type="text" create_input="name" value="John Doe">
 *   <input type="email" create_input="emails" value="john.doe@example.com" data_type="array">
 *   <input type="email" create_input="emails" value="johndoe@example.com" data_type="array">
 * </form>
 * Output:
 * {
 *   name: "John Doe",
 *   emails: ["john.doe@example.com", "johndoe@example.com"]
 * }
 */
function getFormData(selector, fieldNameSelector = "id") {
    let formData = {};
    resetMessageBoxes();
    $(selector).each(function () {
        let elem = $(this);
        const field = elem.attr(fieldNameSelector);
        validateElement(elem, field);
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
        const data = formatData(rawData, dataType);
        if (hasAttr(elem, 'array_of_objects')) {
            if (data === '' || data == null || data.length === 0) {
                return;
            }
            const arrVal = $(this).attr('array_of_objects');
            if (typeof formData[arrVal] === 'undefined') {
                formData[arrVal] = [];
            }
            let objectExists = false;
            for (let i = 0; i < formData[arrVal].length; i++) {
                if (formData[arrVal][i][field] === undefined) {
                    if(dataType === 'array') {
                        if(typeof formData[arrVal][i][field] === 'undefined') {
                            formData[arrVal][i][field] = [];
                        }
                        formData[arrVal][i][field].push(data);
                    }else{
                        formData[arrVal][i][field] = data;
                    }
                    objectExists = true;
                    break;
                }
            }
            if (!objectExists) {
                let newObject = {};
                if(dataType === 'array') {
                    newObject[field] = [];
                    newObject[field].push(data);
                }else{
                    newObject[field] = data;
                }
                formData[arrVal].push(newObject);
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
                if(dataType === 'array') {
                    if (typeof formData[key][field] === 'undefined') {
                        formData[key][field] = [];
                    }
                    if (data != null) {
                        formData[key][field].push(data);
                    }
                }else{
                    formData[key][field] = data;
                }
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