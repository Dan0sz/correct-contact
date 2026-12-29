/**
 * Validates the email fields matching cc_ajax_obj.selectors when they lose focus. Listens on the document, so fields
 * added after the page loaded (e.g. a checkout loaded with AJAX) are validated too.
 */
document.addEventListener('DOMContentLoaded', () => {
    const selectors = cc_ajax_obj.selectors;

    if (!selectors) {
        return;
    }

    document.addEventListener('input', (e) => {
        const emailField = e.target;

        if (!emailField.matches || !emailField.matches(selectors)) {
            return;
        }

        emailField.classList.remove('cc-success');
        emailField.classList.remove('cc-warning');
    });

    document.addEventListener('focusout', (e) => {
        const emailField = e.target;

        if (!emailField.matches || !emailField.matches(selectors)) {
            return;
        }

        if (emailField.classList.contains('cc-success')) {
            return;
        }

        if (!emailField.value) {
            return;
        }

        const message = get_message(emailField);
        let add_message = false;
        message.innerHTML = '';

        set_loader(emailField);

        wp.ajax.post(
            'cc_verify_email',
            {
                email: emailField.value
            }
        ).done(function (response) {
            if (response.code === 200 && response.success === true) {
                // Valid email address.
                emailField.classList.remove('cc-warning');
                emailField.classList.add('cc-success');
            }

            remove_loader(emailField);
        }).fail(function (response) {
            if (response.code === 200 && response.success === false) {
                // Email address is invalid.
                emailField.classList.remove('cc-success');
                emailField.classList.add('cc-warning');

                add_message = true;
            } else {
                // Fail silently on a timeout.
                emailField.classList.remove('cc-success');
                emailField.classList.remove('cc-warning');
            }

            if (add_message === true) {
                message.innerHTML = '<sup><em>' + response.message + '</em></sup>';
            } else {
                message.innerHTML = '';
            }

            remove_loader(emailField);
        });
    });

    /**
     * The message element after the field, created the first time it's needed.
     *
     * @param {HTMLElement} emailField
     * @returns {HTMLElement}
     */
    function get_message(emailField) {
        const next = emailField.nextElementSibling;

        if (next && next.classList.contains('cc-message')) {
            return next;
        }

        const message = document.createElement('div');
        message.classList.add('cc-message');
        emailField.insertAdjacentElement('afterend', message);

        return message;
    }

    function set_loader(element) {
        element.classList.remove('cc-success');
        element.classList.remove('cc-warning');
        element.classList.add('cc-loading');
    }

    function remove_loader(element) {
        element.classList.remove('cc-loading');
    }
});
