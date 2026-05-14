import $ from 'jquery';

/**
 * Validate file from the form.
 * 
 * @param {string} id Id of the field.
 * @param {array} types Allowed file types.
 * @param {array} strings Messages to display.
 * @returns {boolean, string, null}
 */
export default function validateFile(id, types, strings) {

    const element = $(`#${id}`);
    const required = element.data('required');
    const file = element[0].files[0];
    let valid = false;

    if (!required && !file) {
        return '';
    }

    if (!file) {
        element.addClass('is-invalid');
        return false;
    }

    if (!types || types.length === 0) {
        types = ['image/jpeg', 'image/png', 'image/jpg'];    
    }

    const name = file.name;
    const size = file.size / 1024;
    const type = file.type;

    if (name && size <= 5120 && types.includes(type)) {
        valid = true;
    }

    if (!valid) {
        element.addClass('is-invalid');
    } else {
        element.removeClass('is-invalid');
        element.parent().find('.invalid-feedback').remove();
    }

    return valid ? file : false;
}
