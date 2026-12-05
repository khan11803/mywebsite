/* Client-side helpers for form validation and account actions. */

// Bootstrap 5 form validation: highlight invalid fields on submit.
(function () {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();

// Confirm the two password fields match (register + profile pages).
(function () {
    var pw = document.getElementById('password');
    var pw2 = document.getElementById('confirm_password');
    if (pw && pw2) {
        var check = function () {
            pw2.setCustomValidity(pw2.value !== '' && pw.value !== pw2.value
                ? 'Passwords do not match.'
                : '');
        };
        pw.addEventListener('input', check);
        pw2.addEventListener('input', check);
    }
})();

// Delete-account modal: enable the delete button only after typing DELETE.
(function () {
    var input = document.getElementById('delete_confirm_text');
    var btn = document.getElementById('delete_account_btn');
    if (input && btn) {
        input.addEventListener('input', function () {
            btn.disabled = input.value.trim() !== 'DELETE';
        });
    }
})();
