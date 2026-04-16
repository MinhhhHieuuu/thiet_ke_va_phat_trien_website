/**
 * main.js — General UI logic (form validation, dynamic effects)
 */

// ---- FORM VALIDATION UTILITY ----

/**
 * Validate a single form field
 * @returns true if valid, false otherwise (also shows error message)
 */
function validateField(input, message) {
    var group = input.closest('.form-group');
    var errorEl = group ? group.querySelector('.error') : null;

    var valid = input.value.trim() !== '';

    // Email check
    if (valid && input.type === 'email') {
        valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim());
        if (!valid && !message) message = 'Email không hợp lệ.';
    }

    // Phone check (Vietnamese 10-digit)
    if (valid && input.dataset.type === 'phone') {
        valid = /^0\d{9}$/.test(input.value.trim());
        if (!valid && !message) message = 'Số điện thoại không hợp lệ (10 số, bắt đầu bằng 0).';
    }

    if (group) group.classList.toggle('has-error', !valid);
    if (errorEl) errorEl.textContent = valid ? '' : (message || 'Vui lòng điền thông tin này.');

    return valid;
}

/** Validate all required fields in a form, return true if all pass */
function validateForm(form) {
    var fields = form.querySelectorAll('[required]');
    var allValid = true;
    fields.forEach(function(field) {
        if (!validateField(field)) allValid = false;
    });
    return allValid;
}

// ---- ATTACH LIVE VALIDATION ----
document.addEventListener('DOMContentLoaded', function() {

    // Clear error state on input
    document.querySelectorAll('.form-group input, .form-group select, .form-group textarea').forEach(function(el) {
        el.addEventListener('input', function() {
            var group = this.closest('.form-group');
            if (group) group.classList.remove('has-error');
        });
    });

    // Validate forms on submit
    document.querySelectorAll('form[data-validate]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
                // Scroll to first error
                var firstError = form.querySelector('.has-error');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Auto-dismiss alert boxes after 5 seconds
    document.querySelectorAll('.alert').forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity .5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        }, 5000);
    });

    // Simple number-only input for phone fields
    document.querySelectorAll('input[data-type="phone"]').forEach(function(input) {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // "Back to top" scroll button
    var backBtn = document.getElementById('backToTop');
    if (backBtn) {
        window.addEventListener('scroll', function() {
            backBtn.style.display = window.scrollY > 400 ? 'block' : 'none';
        });
        backBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});

// ---- PRODUCT FILTER (products page) ----
function filterProducts() {
    var search   = (document.getElementById('searchInput')   || {}).value || '';
    var category = (document.getElementById('categoryFilter') || {}).value || '';

    search = search.toLowerCase();

    document.querySelectorAll('.product-card').forEach(function(card) {
        var name = (card.dataset.name     || '').toLowerCase();
        var cat  = (card.dataset.category || '').toLowerCase();

        var matchSearch   = !search   || name.includes(search);
        var matchCategory = !category || cat === category.toLowerCase();

        card.style.display = (matchSearch && matchCategory) ? '' : 'none';
    });
}
