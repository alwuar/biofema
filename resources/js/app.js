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

// Panel: renglones que se agregan, quitan y reordenan (cifras, valores, fechas…).
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-rows]').forEach((box) => {
        const list = box.querySelector('[data-rows-list]');
        const template = box.querySelector('[data-row-template]');
        const addButton = box.querySelector('[data-row-add]');
        const max = parseInt(box.dataset.max, 10);

        // Los nombres se numeran según el orden en pantalla, así se guarda en ese orden.
        const renumber = () => {
            list.querySelectorAll('[data-row]').forEach((row, i) => {
                row.querySelectorAll('[data-name]').forEach((input) => {
                    input.name = `rows[${i}][${input.dataset.name}]`;
                });
            });
            addButton.hidden = list.children.length >= max;
        };

        addButton.addEventListener('click', () => {
            list.append(template.content.firstElementChild.cloneNode(true));
            renumber();
            list.lastElementChild.querySelector('input')?.focus();
        });

        list.addEventListener('click', (event) => {
            const row = event.target.closest('[data-row]');
            if (!row) return;
            if (event.target.closest('[data-row-remove]')) row.remove();
            if (event.target.closest('[data-row-up]') && row.previousElementSibling) row.previousElementSibling.before(row);
            if (event.target.closest('[data-row-down]') && row.nextElementSibling) row.nextElementSibling.after(row);
            renumber();
        });

        renumber();
    });
});
