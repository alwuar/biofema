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

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Aparición al hacer scroll. Los hijos de [data-reveal-stagger] entran uno tras otro.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        [...group.children].forEach((child, i) => {
            child.setAttribute('data-reveal', '');
            child.style.setProperty('--d', `${Math.min(i, 8) * 90}ms`);
        });
    });

    const items = document.querySelectorAll('[data-reveal]');
    if (reduceMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
    );
    items.forEach((el) => observer.observe(el));
});

// Las mascotas y anillos del banner siguen un poco al mouse (solo en escritorio).
document.addEventListener('DOMContentLoaded', () => {
    const scene = document.querySelector('[data-parallax-scene]');
    if (!scene || reduceMotion || !window.matchMedia('(pointer: fine)').matches) return;
    const layers = scene.querySelectorAll('[data-depth]');
    let frame = null;
    scene.addEventListener('pointermove', (event) => {
        const rect = scene.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => {
            layers.forEach((layer) => {
                const depth = parseFloat(layer.dataset.depth);
                layer.style.translate = `${x * depth}px ${y * depth}px`;
            });
        });
    });
    scene.addEventListener('pointerleave', () => layers.forEach((layer) => (layer.style.translate = '0 0')));
});
