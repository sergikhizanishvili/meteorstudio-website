import $ from 'jquery';
import submitVerificationForm from './submitVerificationForm';

/**
 * Reset input and form on change.
 */
$('body').on('input change', 'input, select, textarea', function() {

    $(this).removeClass('is-invalid');
    $(this).parent().find('.invalid-feedback').remove();
    $('.form-error').remove();
});

/**
 * Submit verification form on submit.
 */
$('body').on('submit', '#verificationForm', function(e) {
    e.preventDefault();

    const form = $(this);
    form.find('.form-error').remove();
    form.find('#recaptcha_token').remove();

    grecaptcha.ready(function() {
		grecaptcha.execute(tes.recaptchaSiteKey, {action: 'submit'}).then(function(token) {

			var button = document.createElement('input');
			button.type = 'hidden';
			button.name = 'recaptcha_token';
			button.id = 'recaptcha_token';
			button.value = token;

			form.append(button);

			submitVerificationForm(tes);
		});;
	});
});

/**
 * Filter by date.
 */
$('body').on('submit', '#dateFilter', function(e) {
    e.preventDefault();

    const form = $(this);

    let start = form.find('input[name="start_date"]').val();
    let end = form.find('input[name="end_date"]').val();
    let url = window.location.href.split('?')[0];
    let query = window.location.href.split('?')[1];

    if (!start || start === '') {
        start = '';
    }

    if (!end || end === '') {
        end = '';
    }

    if (query) {
        let queries = query.split('&');
        let newQueries = [];

        queries.forEach(function(item) {
            if (item.indexOf('start_date') === -1 && item.indexOf('end_date') === -1) {
                newQueries.push(item);
            }
        });

        newQueries.push('start_date=' + start);
        newQueries.push('end_date=' + end);
        window.location.href = url + '?' + newQueries.join('&');
    } else {
        window.location.href = url + '?start_date=' + start + '&end_date=' + end;
    }
});

/**
 * Reset date filters.
 * 
 */
$('body').on('click', '#resetDateFilters', function(){

    let url = window.location.href.split('?')[0];
    let query = window.location.href.split('?')[1];

    if (query) {
        let queries = query.split('&');
        let newQueries = [];

        queries.forEach(function(item) {
            if (item.indexOf('start_date') === -1 && item.indexOf('end_date') === -1) {
                newQueries.push(item);
            }
        });

        window.location.href = url + '?' + newQueries.join('&');
    } else {
        window.location.href = url;
    }
});