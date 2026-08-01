/**
 * AJAX Core Handler
 * Standardizes form submissions and JSON responses.
 * ISO/IEC 25010 compliant: Usability & Failure Tolerance.
 */

document.addEventListener('submit', async (e) => {
    const form = e.target;
    
    // Only intercept forms that don't have 'data-no-ajax'
    if (form.hasAttribute('data-no-ajax')) return;

    e.preventDefault();

    const submitBtn = form.querySelector('[type="submit"]');
    const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
    
    try {
        // UI Feedback: Loading state
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
        }

        const formData = new FormData(form);
        const url = form.getAttribute('action');
        const method = form.getAttribute('method') || 'POST';

        const response = await fetch(url, {
            method: method,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            },
            body: method.toUpperCase() === 'GET' ? null : formData
        });

        const data = await response.json();

        if (response.ok && data.status === 'success') {
            // Success Handling
            handleAjaxSuccess(data, form);
        } else {
            // Error Handling (Validation or Server Error)
            handleAjaxError(data, form);
        }

    } catch (error) {
        console.error('AJAX Error:', error);
        alert('A network error occurred. Please try again.');
    } finally {
        // Reset button
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    }
});

/**
 * Handle successful responses
 */
function handleAjaxSuccess(data, form) {
    if (data.message) {
        console.log('Success:', data.message);
    }

    // Dispatch custom event for page-specific handlers
    const event = new CustomEvent('form-success', { detail: { data, form } });
    document.dispatchEvent(event);

    if (data.redirect_url) {
        setTimeout(() => {
            window.location.href = data.redirect_url;
        }, data.message ? 1000 : 0);
    }
}

/**
 * Handle error responses
 */
function handleAjaxError(data, form) {
    const message = data.message || 'An error occurred.';
    
    // Clear previous errors
    form.querySelectorAll('.error-feedback').forEach(el => el.remove());
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    if (data.errors) {
        // Inline validation errors
        Object.keys(data.errors).forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-feedback text-xs text-red-500 mt-1';
                errorDiv.innerText = data.errors[field][0];
                input.parentNode.appendChild(errorDiv);
            }
        });
    } else {
        // General error alert
        alert(message);
    }
}
