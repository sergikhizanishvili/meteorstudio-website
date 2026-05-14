import $ from 'jquery';

/**
 * Validate fields from the form.
 * 
 * @param {string} id Id of the field.
 * @param {array} strings Messages to display.
 * @returns {boolean, string, null}
 * @since 1.0.0
 */
export default function validateField(id, strings) {

    const element = $(`#${id}`);
    const type = element.data('type');
    const required = element.data('required');
    const value = element.val();
    let valid = false;

    if (!required && (!value || value.length === 0)) {
        return '';
    }

    switch (type) {

        case 'text':
            valid = value.length > 0;
            break;

        case 'email':
            const reg_email = /^([A-Za-z0-9_\-\.+])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
            valid = (reg_email.test(value)) ? true : false;
            break;

        case 'integer':
        case 'float':
        case 'phone':
            valid = (value && !isNaN(value) && value > 0) ? true : false;
            break;

        case 'checkbox':
            valid = element.is(':checked');
            break;

        case 'birthdate':
            const date = new Date(value).getTime();
            const today = new Date().getTime();
            const age = Math.floor((today - date) / (365.25 * 24 * 60 * 60 * 1000));
            valid = (age >= 18) ? true : false;
            break;

        case 'url':
            const reg_url = /^(http|https):\/\/[^ "]+$/;
            valid = (reg_url.test(value)) ? true : false;
            break;

        default:
            valid = false;
            break;
    }

    if (!valid) {
        element.addClass('is-invalid');
    } else {
        element.removeClass('is-invalid');
        element.parent().find('.invalid-feedback').remove();
    }

    return valid ? value : false;
}
