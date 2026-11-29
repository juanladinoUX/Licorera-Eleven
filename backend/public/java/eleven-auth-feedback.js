/** ELEVEN v7 - validación clara antes del envío; el servidor siempre vuelve a validar. */
(() => {
    'use strict';
    const dialog = document.getElementById('eleven-auth-dialog');
    if (!dialog) return;
    const form = document.getElementById('eleven-register-form');
    const errorsList = document.getElementById('auth-dialog-errors');
    const humanNames = {
        Nombre:'Nombre', Apellido:'Apellido', N_Documento:'Número de documento',
        Correo:'Correo electrónico', Direccion:'Dirección',
        password:'Contraseña', password_confirmation:'Confirmar contraseña'
    };
    let firstInvalid = null;
    const open = () => {
        if (typeof dialog.showModal === 'function') {
            if (!dialog.open) dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }
    };
    const close = () => {
        if (typeof dialog.close === 'function' && dialog.open) dialog.close();
        else dialog.removeAttribute('open');
        if (firstInvalid) {firstInvalid.focus(); firstInvalid = null;}
        else if (dialog.matches('[data-register-success]')) document.getElementById('email')?.focus();
    };
    dialog.querySelectorAll('[data-auth-dismiss]').forEach(button => button.addEventListener('click', close));
    dialog.addEventListener('click', event => { if (event.target === dialog) close(); });

    // En la pantalla de acceso, celebrar el registro sin iniciar sesión automáticamente.
    if (dialog.matches('[data-register-success]')) { open(); return; }
    if (!form || !errorsList) return;
    const input = name => form.elements.namedItem(name);
    const mark = names => {
        form.querySelectorAll('.eleven-register-invalid').forEach(el => {
            el.classList.remove('eleven-register-invalid');
            el.removeAttribute('aria-invalid');
        });
        firstInvalid = null;
        for (const name of names) {
            const el = input(name);
            if (el instanceof HTMLElement) {
                el.classList.add('eleven-register-invalid');
                el.setAttribute('aria-invalid','true');
                if (!firstInvalid) firstInvalid = el;
            }
        }
    };
    const show = errors => {
        errorsList.replaceChildren();
        const used = new Set();
        const names = [];
        Object.entries(errors).forEach(([key, messages]) => {
            names.push(key);
            for (const raw of (Array.isArray(messages) ? messages : [messages])) {
                const message = String(raw || '').trim();
                if (!message || used.has(message)) continue;
                used.add(message);
                const li = document.createElement('li');
                li.textContent = message;
                errorsList.appendChild(li);
            }
        });
        mark(names);
        if (errorsList.children.length) open();
    };
    const serverErrors = document.getElementById('eleven-register-errors');
    if (serverErrors) {
        try { show(JSON.parse(serverErrors.textContent)); }
        catch { /* El formulario seguirá validándose antes de enviarse. */ }
    }
    form.addEventListener('input', event => {
        if (event.target instanceof HTMLElement && event.target.classList.contains('eleven-register-invalid')) {
            event.target.classList.remove('eleven-register-invalid');
            event.target.removeAttribute('aria-invalid');
        }
    });
    form.addEventListener('submit', event => {
        const errors = {};
        for (const [key,label] of Object.entries(humanNames)) {
            const el = input(key);
            if (!(el instanceof HTMLInputElement)) continue;
            const value = el.value.trim();
            if (!value) errors[key] = [`El campo ${label.toLowerCase()} es obligatorio.`];
            else if (el.maxLength > 0 && value.length > el.maxLength) errors[key] = [`${label} no puede superar los ${el.maxLength} caracteres.`];
        }
        const email = String(input('Correo')?.value || '').trim();
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            errors.Correo = ['Ingresa un correo electrónico válido (por ejemplo, nombre@correo.com).'];
        }
        const password = String(input('password')?.value || '');
        if (password) {
            const problems = [];
            if (password.length < 8) problems.push('La contraseña debe tener al menos 8 caracteres.');
            if (!/[A-ZÁÉÍÓÚÑ]/.test(password) || !/[a-záéíóúñ]/.test(password)) problems.push('La contraseña debe incluir una mayúscula y una minúscula.');
            if (!/[0-9]/.test(password)) problems.push('La contraseña debe incluir al menos un número.');
            if (problems.length) errors.password = problems;
        }
        const confirmation = String(input('password_confirmation')?.value || '');
        if (confirmation && password !== confirmation) errors.password_confirmation = ['Las contraseñas no coinciden.'];
        if (Object.keys(errors).length) {event.preventDefault(); show(errors);}
    });
})();
