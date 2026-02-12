document.addEventListener('DOMContentLoaded', function () {
    const errorModalElement = document.getElementById('errorModal');
    if (errorModalElement) {
        const errorType = errorModalElement.getAttribute('data-error-type');
        const errorMessage = errorModalElement.getAttribute('data-error-message');

        if (errorType && errorMessage) {
            const modalBody = errorModalElement.querySelector('.modal-body');
            const modalTitle = errorModalElement.querySelector('.modal-title');

            if (modalBody && modalTitle) {
                modalTitle.textContent = errorType === 'wrong_email' ? 'Login Error' : 'Password Error';
                modalBody.textContent = errorMessage;

                const modal = new coreui.Modal(errorModalElement);
                modal.show();
            }
        }
    }
});
