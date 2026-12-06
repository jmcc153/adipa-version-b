import $ from 'jquery';

var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

var validators = {
    nome: function (value) {
        return value.trim().length >= 2;
    },
    email: function (value) {
        return emailPattern.test(value.trim());
    },
    messaggio: function (value) {
        return value.trim().length >= 10;
    },
};

/**
 * Client-side contact form validation. The success state is visual only:
 * the brief explicitly says no backend is required.
 */
export default function initContactForm() {
    var $form = $('[data-contact-form]');

    if (!$form.length) {
        return;
    }

    var $success = $('[data-contact-success]');
    var $fields = $form.find('[data-field]');
    var touched = {};

    function setError($field, hasError) {
        var name = $field.data('field');
        var $error = $('#' + name + '-error');

        $field.attr('aria-invalid', hasError ? 'true' : 'false');

        if (hasError) {
            $field.attr('aria-describedby', name + '-error');
            $error.find('[data-error-text]').text($error.attr('data-error-message'));
            $error.prop('hidden', false);
        } else {
            $field.removeAttr('aria-describedby');
            $error.prop('hidden', true);
        }
    }

    function validateField($field) {
        var name = $field.data('field');
        var value = $field.val() || '';
        var isValid = validators[name] ? validators[name](value) : true;

        setError($field, !isValid);

        return isValid;
    }

    $fields.on('blur', function () {
        var $field = $(this);

        touched[$field.data('field')] = true;
        validateField($field);
    });

    $fields.on('input', function () {
        var $field = $(this);

        if (touched[$field.data('field')]) {
            validateField($field);
        }
    });

    $form.on('submit', function (event) {
        event.preventDefault();

        var isValid = true;

        $fields.each(function () {
            var $field = $(this);

            touched[$field.data('field')] = true;

            if (!validateField($field)) {
                isValid = false;
            }
        });

        if (!isValid) {
            $fields.filter('[aria-invalid="true"]').first().trigger('focus');
            return;
        }

        $form.prop('hidden', true);
        $success.prop('hidden', false).trigger('focus');
    });

    $('[data-contact-reset]').on('click', function () {
        $form[0].reset();

        $fields.each(function () {
            $(this).attr('aria-invalid', 'false').removeAttr('aria-describedby');
        });

        $form.find('.c-form__error').prop('hidden', true);

        touched = {};

        $success.prop('hidden', true);
        $form.prop('hidden', false);
        $fields.first().trigger('focus');
    });
}
