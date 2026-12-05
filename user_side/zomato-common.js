/* Global Toast System */
function showToast(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    let icon = '✅';
    if (type === 'error') icon = '❌';
    if (type === 'info') icon = 'ℹ️';

    toast.innerHTML = `<span>${icon}</span> <span>${message}</span>`;
    container.appendChild(toast);

    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.classList.add('fade-out');
        setTimeout(() => {
            toast.remove();
            if (container.childNodes.length === 0) {
                container.remove();
            }
        }, 500);
    }, 3000);
}

// Global Cart Counter update
function updateGlobalCartCount() {
    const cart = JSON.parse(localStorage.getItem('zomatoCart')) || [];
    const counts = document.querySelectorAll('#cartCount');
    counts.forEach(el => {
        el.textContent = cart.length;
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    updateGlobalCartCount();
});
