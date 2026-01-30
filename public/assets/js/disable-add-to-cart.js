// Disable add-to-cart button after first click to prevent double submission

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[action$="/cart/add"], form[action$="/cart/add-custom"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            }
        });
    });
});
