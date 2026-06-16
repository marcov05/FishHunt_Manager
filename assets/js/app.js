document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((button) => {
        button.addEventListener('click', (event) => {
            const message = button.getAttribute('data-confirm') || 'Confirmar esta ação?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
