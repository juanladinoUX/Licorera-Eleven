/** ELEVEN - selección informativa persistente por navegador y usuario. */
(() => {
    'use strict';
    const root = document.querySelector('[data-eleven-list-root]');
    if (!root || root.dataset.elevenListInitialized === '1') return; // Evita escuchas duplicadas.
    root.dataset.elevenListInitialized = '1'; // Admin y visitantes no usan la lista interactiva.

    const key = `eleven-list-v6-${root.dataset.storageUser}`;
    const fallbackImage = root.dataset.placeholder || '';
    const panel = root.querySelector('#eleven-list-panel');
    const toggle = root.querySelector('[data-list-toggle]');
    const closer = root.querySelector('[data-list-close]');
    const counter = root.querySelector('[data-list-count]');
    const itemsContainer = root.querySelector('[data-list-items]');
    const clearButton = root.querySelector('[data-list-clear]');
    const toast = root.querySelector('[data-list-toast]');
    const demoForm = root.querySelector('[data-list-demo-form]');
    const demoItems = root.querySelector('[data-list-demo-items]');
    const demoSubmit = root.querySelector('[data-list-demo-submit]');
    const errorBox = root.querySelector('[data-list-server-error]');
    const initialServerError = (root.dataset.listServerError || '').trim();
    const LIMIT = 50;
    const MAX_REFERENCE_QUANTITY = 20; // Cantidad del ejercicio académico en MySQL.
    let toastTimeout;

    const safeImage = (value) => {
        try {
            const url = new URL(value, window.location.href);
            return url.origin === window.location.origin && /^https?:$/.test(url.protocol)
                ? url.href : fallbackImage;
        } catch { return fallbackImage; }
    };
    const parseItem = (item) => {
        if (!item || typeof item !== 'object') return null;
        const id = String(item.id || '');
        if (!/^\d{1,15}$/.test(id)) return null;
        const name = String(item.name || '').slice(0, 100).trim();
        if (!name) return null;
        const quantity = Number(item.quantity);
        return { id, name, image: safeImage(item.image), quantity: Number.isSafeInteger(quantity) ? Math.max(1, Math.min(MAX_REFERENCE_QUANTITY, quantity)) : 1 };
    };
    const readItems = () => {
        try {
            const data = JSON.parse(localStorage.getItem(key) || '[]');
            if (!Array.isArray(data)) return [];
            return [...new Map(data.map(parseItem).filter(Boolean).map(item => [item.id, item])).values()].slice(0, LIMIT);
        } catch { return []; }
    };
    let selected = readItems();
    const persist = () => {
        try { localStorage.setItem(key, JSON.stringify(selected)); }
        catch { /* Si el navegador bloquea almacenamiento, sigue disponible esta sesión. */ }
    };
    const showToast = (message) => {
        if (!toast) return;
        clearTimeout(toastTimeout);
        toast.textContent = message;
        toast.hidden = false;
        toastTimeout = setTimeout(() => { toast.hidden = true; }, 2300);
    };
    const make = (tag, className, text) => {
        const el = document.createElement(tag);
        if (className) el.className = className;
        if (text !== undefined) el.textContent = text;
        return el;
    };
    const syncButtons = () => {
        const ids = new Set(selected.map(item => item.id));
        document.querySelectorAll('[data-eleven-save]').forEach(button => {
            const active = ids.has(button.dataset.itemId);
            const title = button.dataset.itemName || 'producto';
            button.setAttribute('aria-pressed', String(active));
            button.setAttribute('aria-label', active ? `Quitar ${title} de mi lista` : `Guardar ${title} en mi lista`);
            button.title = active ? 'Quitar de mi lista' : 'Guardar en mi lista';
            const icon = button.querySelector('i');
            if (icon) icon.className = active ? 'fa-solid fa-check' : 'fa-solid fa-cart-plus';
        });
        const totalUnits = selected.reduce((sum, item) => sum + item.quantity, 0);
        counter.textContent = String(totalUnits);
        counter.setAttribute('aria-label', `${totalUnits} unidades seleccionadas para el ejercicio`);
        clearButton.disabled = selected.length === 0;
        if (demoSubmit) demoSubmit.disabled = selected.length === 0;
    };
    const render = () => {
        itemsContainer.replaceChildren();
        if (!selected.length) {
            const empty = make('div', 'eleven-list-empty');
            const icon = make('i', 'fa-solid fa-basket-shopping');
            icon.setAttribute('aria-hidden','true');
            empty.append(icon, make('strong', '', 'Todavía no has guardado productos'),
                make('p', '', 'Usa el botón de cada tarjeta para añadirla a esta lista.'));
            itemsContainer.append(empty);
        } else {
            selected.forEach(item => {
                const row = make('article','eleven-list-item');
                const image = make('img','eleven-list-item-img');
                image.src = safeImage(item.image);
                image.alt = '';
                image.loading = 'lazy';
                image.addEventListener('error', () => {
                    if (image.src !== fallbackImage) image.src = fallbackImage;
                }, { once: true });
                const info = make('div','eleven-list-item-info');
                info.append(make('h3','eleven-list-item-title',item.name),
                    make('p','eleven-list-item-subtitle','Unidades seleccionadas'));
                const quantityGroup = make('div','eleven-list-qty');
                quantityGroup.setAttribute('role','group');
                quantityGroup.setAttribute('aria-label',`Cantidad de ${item.name}`);
                const decrease = make('button','eleven-list-qty-button','−');
                decrease.type = 'button';
                decrease.dataset.listQty = item.id;
                decrease.dataset.qtyDelta = '-1';
                decrease.disabled = item.quantity <= 1;
                decrease.setAttribute('aria-label',`Reducir cantidad de ${item.name}`);
                const quantityLabel = make('output','eleven-list-qty-value',String(item.quantity));
                quantityLabel.setAttribute('aria-label',`${item.quantity} unidades seleccionadas`);
                const increase = make('button','eleven-list-qty-button','+');
                increase.type = 'button';
                increase.dataset.listQty = item.id;
                increase.dataset.qtyDelta = '1';
                increase.disabled = item.quantity >= MAX_REFERENCE_QUANTITY;
                increase.setAttribute('aria-label',`Aumentar cantidad de ${item.name}`);
                quantityGroup.append(decrease,quantityLabel,increase);
                info.append(quantityGroup);
                const remove = make('button','eleven-list-remove');
                remove.type = 'button';
                remove.setAttribute('aria-label',`Quitar ${item.name} de mi lista`);
                remove.dataset.removeId = item.id;
                const ico = make('i','fa-solid fa-trash-can');
                ico.setAttribute('aria-hidden','true');
                remove.append(ico);
                row.append(image,info,remove);
                itemsContainer.append(row);
            });
        }
        syncButtons();
    };
    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Cerrar mi lista de productos' : 'Abrir mi lista de productos guardados');
    };
    const update = () => {
        if (errorBox) { errorBox.textContent = ''; errorBox.hidden = true; }
        persist();
        render();
    };

    document.addEventListener('click', event => {
        const add = event.target.closest('[data-eleven-save]');
        if (add) {
            const item = parseItem({ id:add.dataset.itemId, name:add.dataset.itemName, image:add.dataset.itemImage });
            if (!item) return;
            const exists = selected.some(entry => entry.id === item.id);
            if (exists) {
                selected = selected.filter(entry => entry.id !== item.id);
                showToast('Eliminado de tu lista');
            } else {
                if (selected.length >= LIMIT) { showToast('Tu lista llegó al máximo de 50 productos'); return; }
                selected.unshift(item);
                showToast('¡Producto guardado!');
            }
            update();
            setOpen(true);
            return;
        }
        const changeQuantity = event.target.closest('[data-list-qty]');
        if (changeQuantity && root.contains(changeQuantity)) {
            const item = selected.find(entry => entry.id === changeQuantity.dataset.listQty);
            const delta = Number(changeQuantity.dataset.qtyDelta);
            if (item && (delta === 1 || delta === -1)) {
                item.quantity = Math.max(1, Math.min(MAX_REFERENCE_QUANTITY, item.quantity + delta));
                update();
            }
            return;
        }
        const remove = event.target.closest('[data-remove-id]');
        if (remove && root.contains(remove)) {
            selected = selected.filter(entry => entry.id !== remove.dataset.removeId);
            update();
            showToast('Eliminado de tu lista');
            return;
        }
        if (!panel.hidden && !root.contains(event.target)) setOpen(false);
    });
    if (demoForm) demoForm.addEventListener('submit', event => {
        if (!selected.length) { event.preventDefault(); showToast('Primero guarda un producto'); return; }
        demoItems.value = JSON.stringify(selected.map(item => ({id: item.id, quantity: item.quantity})));
    });
    toggle.addEventListener('click', () => setOpen(panel.hidden));
    closer.addEventListener('click', () => { setOpen(false); toggle.focus(); });
    clearButton.addEventListener('click', () => {
        if (!selected.length) return;
        selected = [];
        update();
        showToast('Lista vaciada');
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !panel.hidden) { setOpen(false); toggle.focus(); }
    });
    window.addEventListener('storage', event => {
        if (event.key !== key) return;
        selected = readItems();
        render();
    });
    render();
    // El servidor puede rechazar una cantidad superior al inventario.
    // Mostrar el motivo tras el redirect evita que el botón parezca no funcionar.
    if (initialServerError && errorBox) {
        errorBox.textContent = initialServerError;
        errorBox.hidden = false;
        setOpen(true);
    }
})();
