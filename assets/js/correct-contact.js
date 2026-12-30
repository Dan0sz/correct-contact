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

        // A check that's still running is for the previous address: its answer is ignored, so it can't end the loader.
        emailField.classList.remove('cc-success');
        emailField.classList.remove('cc-warning');
        emailField.classList.remove('cc-loading');

        // The message (and its suggestion) was for the previous address.
        const next = emailField.nextElementSibling;

        if (next && next.classList.contains('cc-message')) {
            next.innerHTML = '';
        }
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
        const email = emailField.value;
        let add_message = false;
        message.innerHTML = '';

        set_loader(emailField);

        wp.ajax.post(
            'cc_verify_email',
            {
                email: email
            }
        ).done(function (response) {
            // The field changed while this was checked: the check of its current value decides.
            if (emailField.value !== email) {
                return;
            }

            if (response.code === 200 && response.success === true) {
                // Valid email address.
                emailField.classList.remove('cc-warning');
                emailField.classList.add('cc-success');
            }

            remove_loader(emailField);
        }).fail(function (response) {
            if (emailField.value !== email) {
                return;
            }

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
                set_message(message, response, emailField);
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

    /**
     * A suggestion (the address that was probably meant) replaces %s in the message, as a link that corrects the field.
     * Added as text: it contains what the user typed.
     *
     * @param {HTMLElement} message
     * @param {{message: string, suggestion?: string}} response
     * @param {HTMLInputElement} emailField
     */
    function set_message(message, response, emailField) {
        const parts = response.message.split('%s');

        message.innerHTML = '';
        message.append(parts[0]);

        if (response.suggestion && parts.length > 1) {
            const link = document.createElement('a');

            link.href = '#';
            link.classList.add('cc-suggestion');
            link.textContent = response.suggestion;
            link.addEventListener('click', (e) => {
                e.preventDefault();

                emailField.value = response.suggestion;
                message.innerHTML = '';

                // Let the form (and this script, which validates the corrected address) know the field changed.
                emailField.dispatchEvent(new Event('input', {bubbles: true}));
                emailField.dispatchEvent(new Event('change', {bubbles: true}));
                emailField.dispatchEvent(new FocusEvent('focusout', {bubbles: true}));
            });

            message.append(link, parts.slice(1).join('%s'));
        }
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
