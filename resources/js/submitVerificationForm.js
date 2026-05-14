import $ from 'jquery';
import validateField from './validateField';
import validateFile from './validateFile';

/**
 * Submit verification form.
 * 
 * @param {array} strings Messages to display.
 * @returns {void}
 * @since 1.0.0
 */
export default function submitVerificationForm(strings) {

    const form = $('#verificationForm');

    /**
     * Remove all errors and loaders before continue.
     */
    form.find('input, select, textarea').removeClass('is-invalid');
    form.find('.invalid-feedback').remove();
    form.find('.form-error').remove();

    /**
     * Get all fields and validate them.
     */
    const data = {
        first_name: validateField('first_name', strings),
        last_name: validateField('last_name', strings),
        birth_date: validateField('birth_date', strings),
        email: validateField('email', strings),
        phone_code: validateField('phone_code', strings),
        phone: validateField('phone', strings),
        country: validateField('country', strings),
        pid: validateField('pid', strings),
        facebook_url: validateField('facebook_url', strings),
        instagram_url: validateField('instagram_url', strings),
        bio: $('#bio').val(),
        avatar: validateFile('avatar', ['image/jpeg', 'image/png', 'image/jpg'], strings),
        consent: $('#consent').is(':checked') ? true : false,
        recaptcha_token: $('#recaptcha_token').val(),
    };

    const quiz = [];
    form.find('textarea[name="quiz"]').each(function() {
        const question = $(this).attr('placeholder');
        const answer = validateField($(this).attr('id'), strings);
        if (question && answer) {
            quiz.push({
                question: question,
                answer: answer
            });
        }
    });

    /**
     * Check if all fields are valid.
     */
    let check = 0;
    Object.keys(data).forEach(key => {

        if (data[key] === false) {
            check++;
        }
    });

    Object.keys(quiz).forEach(key => {
        if (!quiz[key].answer) {
            check++;
        }
    });
    
    /**
     * Validate that either Facebook or Instagram URL is provided.
     */
    if (!data.facebook_url && !data.instagram_url) {
        form.append('<div class="form-error">' + tes.fbOrInstagram + '</div>');
        return;
    }

    /**
     * If there are errors, stop here.
     */
    if (check > 0) {
        return;
    }

    /**
     * If there are no errors, submit the form.
     */
    const formData = new FormData();

    Object.keys(data).forEach(key => {
        formData.append(key, data[key]);
    });

    formData.append('quiz', JSON.stringify(quiz));

    $.ajax({
        url: tes.apiUrl + '/webapi/register',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function (xhr) {
            xhr.setRequestHeader('Accept', 'application/json');
            form.find('button[type="submit"]').prop('disabled', true);
            form.find('button[type="submit"]').prepend('<span class="loader me-2"><i class="fas fa-spinner fa-spin"></i></span>');
        },
        success: function (data) {
            form.addClass('d-none');
            $('#verificationFormSuccess').removeClass('d-none');
        },
        error: function (data) {
            form.append('<div class="form-error">' + data.responseJSON.message + '</div>');
        },
        complete: function () {
            form.find('button[type="submit"]').prop('disabled', false);
            form.find('button[type="submit"] span.loader').remove();
        }
    });
}
