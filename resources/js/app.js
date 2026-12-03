// Muestra u oculta bloques del checkout según la opción elegida (entrega y factura).
function syncToggles() {
    document.querySelectorAll('[data-show-when]').forEach((el) => {
        const [name, values] = el.dataset.showWhen.split('=');
        const checked = document.querySelector(`input[name="${name}"]:checked`);
        const visible = checked && values.split(',').includes(checked.value);
        el.hidden = !visible;
        el.querySelectorAll('input, select, textarea').forEach((input) => (input.disabled = !visible));
    });
}

document.addEventListener('change', (event) => {
    if (event.target.matches('input[type="radio"]')) syncToggles();
});
document.addEventListener('DOMContentLoaded', syncToggles);

// Copiar código de cupón.
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy]');
    if (!button) return;
    try {
        await navigator.clipboard.writeText(button.dataset.copy);
        const original = button.textContent;
        button.textContent = '¡Copiado!';
        setTimeout(() => (button.textContent = original), 1500);
    } catch {
        // Sin permiso de portapapeles: el código queda visible para copiarlo a mano.
    }
});
