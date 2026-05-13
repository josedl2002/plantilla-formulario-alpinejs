import './bootstrap';
import Alpine from 'alpinejs';

Alpine.start();

// resources/js/app.js - Minimalista, solo lo esencial

// Toast minimalista para feedback
window.showToast = function(title, message, type = 'info') {
    // Crear toast dinámico si no existe contenedor
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'position-fixed top-0 end-0 p-3 z-3';
        container.style.cssText = 'z-index: 1100; pointer-events: none;';
        document.body.appendChild(container);
    }
    
    const colors = {
        success: 'bg-success text-white',
        error: 'bg-error text-white', 
        warning: 'bg-warning text-dark',
        info: 'bg-primary text-white'
    };
    
    const toast = document.createElement('div');
    toast.className = `toast border-0 shadow-md mb-2 ${colors[type] || colors.info}`;
    toast.style.cssText = 'pointer-events: auto; min-width: 280px;';
    toast.innerHTML = `
        <div class="toast-body d-flex align-items-center gap-2 py-2 px-3">
            <strong class="small">${title}</strong>
            <span class="small opacity-90 flex-grow-1">${message}</span>
            <button type="button" class="btn-close btn-close-white opacity-75" onclick="this.closest('.toast').remove()"></button>
        </div>
    `;
    
    container.appendChild(toast);
    
    // Auto-remover después de 4 segundos
    setTimeout(() => {
        toast.style.transition = 'opacity 0.2s ease';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 200);
    }, 4000);
};

// Mejora de UX: Auto-focus en primer campo de cada paso
document.addEventListener('alpine:initialized', () => {
    const observer = new MutationObserver(() => {
        const activeStep = document.querySelector('[x-show="currentStep === ..."]');
        if (activeStep) {
            const firstInput = activeStep.querySelector('input:not([type="hidden"]), select, textarea');
            if (firstInput && !firstInput.disabled) {
                setTimeout(() => firstInput.focus({ preventScroll: true }), 100);
            }
        }
    });
    observer.observe(document.body, { childList: true, subtree: true });
});