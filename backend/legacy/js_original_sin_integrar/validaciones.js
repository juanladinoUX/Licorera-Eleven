
const ELEVEN_ACCOUNTS_KEY = 'elevenAccountsV1';
const ELEVEN_SESSION_KEY = 'elevenSessionV1';

function leerCuentasEleven() {
    try { return JSON.parse(localStorage.getItem(ELEVEN_ACCOUNTS_KEY)) || []; }
    catch (_) { return []; }
}
function guardarCuentasEleven(cuentas) {
    localStorage.setItem(ELEVEN_ACCOUNTS_KEY, JSON.stringify(cuentas));
}
function correoValido(correo) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo); }
function contrasenaValida(valor) { return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/.test(valor); }
function nombreValido(nombre) { return /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s.'-]+$/.test(nombre); }
function telefonoValido(telefono) { return !telefono || /^3\d{9}$/.test(telefono); }
function setError(input, selector, mensaje) {
    if (input) { input.classList.toggle('invalido', Boolean(mensaje)); input.classList.toggle('valido', !mensaje); }
    const output = typeof selector === 'string' ? document.getElementById(selector) : selector;
    if (output) output.textContent = mensaje || '';
}
function exitoEn(selector, mensaje) {
    const el = document.getElementById(selector);
    if (el) { el.textContent = mensaje; el.style.display = 'block'; }
}
function errorEn(selector, mensaje) {
    const el = document.getElementById(selector);
    if (el) { el.textContent = mensaje; el.style.display = 'block'; }
}
function avisoEleven(mensaje, tipo = 'success') {
    if (window.ElevenStore?.notify) window.ElevenStore.notify(mensaje, tipo);
    else window.alert(mensaje);
}

function configurarOjosPassword() {
    document.querySelectorAll('.boton-ojo[data-target]').forEach(boton => {
        boton.addEventListener('click', () => {
            const input = document.getElementById(boton.dataset.target);
            if (!input) return;
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            boton.setAttribute('aria-pressed', String(visible));
            boton.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
            const icono = boton.querySelector('i');
            if (icono) {
                icono.classList.toggle('fa-eye', !visible);
                icono.classList.toggle('fa-eye-slash', visible);
            }
        });
    });
}

function configurarRegistro() {
    const form = document.getElementById('formRegistro');
    if (!form) return;
    const fields = {
        nombre: document.getElementById('nombre'), correo: document.getElementById('correoRegistro'),
        telefono: document.getElementById('telefono'), tipoDocumento: document.getElementById('tipoDocumento'),
        documento: document.getElementById('documento'), direccion: document.getElementById('direccion'),
        barrio: document.getElementById('barrio'), localidad: document.getElementById('localidad'),
        password: document.getElementById('contrasenaRegistro'), confirm: document.getElementById('confirmarContrasena'),
        terms: document.getElementById('terminos')
    };
    const errors = {
        nombre: 'errorNombre', correo: 'errorCorreoRegistro', telefono: 'errorTelefono',
        tipoDocumento: 'errorTipoDocumento', documento: 'errorDocumento', direccion: 'errorDireccion',
        barrio: 'errorBarrio', localidad: 'errorLocalidad', password: 'errorContrasenaRegistro',
        confirm: 'errorConfirmarContrasena', terms: 'errorTerminos'
    };
    const validate = () => {
        const nombre = fields.nombre.value.trim();
        const correo = fields.correo.value.trim().toLowerCase();
        const telefono = fields.telefono.value.trim();
        const documento = fields.documento.value.trim();
        const tipoDocumento = fields.tipoDocumento.value;
        const direccion = fields.direccion.value.trim();
        const barrio = fields.barrio.value.trim();
        const localidad = fields.localidad.value.trim();
        const password = fields.password.value;
        const confirm = fields.confirm.value;
        const errorsByField = {
            nombre: !nombre ? 'El nombre completo es obligatorio.' : !nombreValido(nombre) ? 'Usa solo letras, espacios y signos básicos.' : '',
            correo: !correo ? 'El correo es obligatorio.' : !correoValido(correo) ? 'Ingresa un correo electrónico válido.' : '',
            telefono: !telefono ? 'El teléfono es obligatorio.' : !telefonoValido(telefono) ? 'Debe tener 10 dígitos y comenzar por 3.' : '',
            tipoDocumento: !tipoDocumento ? 'Selecciona CC o CE.' : '',
            documento: !documento ? 'El documento es obligatorio.' : !/^[A-Za-z0-9.-]{5,20}$/.test(documento) ? 'Ingresa un documento válido (5 a 20 caracteres).' : '',
            direccion: !direccion ? 'La dirección de entrega es obligatoria.' : '',
            barrio: !barrio ? 'El barrio es obligatorio.' : '',
            localidad: !localidad ? 'La localidad o municipio es obligatorio.' : '',
            password: !password ? 'La contraseña es obligatoria.' : !contrasenaValida(password) ? 'Usa al menos 8 caracteres, mayúscula, minúscula y número.' : '',
            confirm: !confirm ? 'Confirma tu contraseña.' : confirm !== password ? 'Las contraseñas no coinciden.' : '',
            terms: fields.terms.checked ? '' : 'Debes aceptar los términos y condiciones.'
        };
        Object.entries(errorsByField).forEach(([key, message]) => {
            if (key === 'terms') {
                const output = document.getElementById(errors.terms); if (output) output.textContent = message;
            } else setError(fields[key], errors[key], message);
        });
        return !Object.values(errorsByField).some(Boolean);
    };
    Object.values(fields).forEach(field => {
        if (!field || field.type === 'checkbox') return;
        ['input', 'change'].forEach(eventName => field.addEventListener(eventName, () => {
            const success = document.getElementById('exitoRegistro'); if (success) success.style.display = 'none';
        }));
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        const success = document.getElementById('exitoRegistro'); if (success) success.style.display = 'none';
        if (!validate()) return;
        const correo = fields.correo.value.trim().toLowerCase();
        const cuentas = leerCuentasEleven();
        if (correo === 'admin@eleven.com') {
            setError(fields.correo, errors.correo, 'Este correo está reservado para la cuenta administrativa.');
            avisoEleven('Este correo está reservado para el administrador de Eleven.', 'error');
            return;
        }
        if (cuentas.some(cuenta => cuenta.email.toLowerCase() === correo)) {
            setError(fields.correo, errors.correo, 'Ya existe una cuenta con este correo. Inicia sesión.');
            avisoEleven('Este correo ya está registrado. Inicia sesión para continuar.', 'error');
            return;
        }
        const cuenta = {
            name: fields.nombre.value.trim(), email: correo,
            phone: fields.telefono.value.trim(), documentType: fields.tipoDocumento.value,
            document: fields.documento.value.trim(), address: fields.direccion.value.trim(),
            neighborhood: fields.barrio.value.trim(), locality: fields.localidad.value.trim(),
            password: fields.password.value, role: 'client', status: 'active', createdAt: new Date().toISOString()
        };
        cuentas.push(cuenta); guardarCuentasEleven(cuentas);
        form.reset();
        document.querySelectorAll('#formRegistro .valido, #formRegistro .invalido').forEach(el => el.classList.remove('valido','invalido'));
        Object.values(errors).forEach(id => { const el = document.getElementById(id); if (el) el.textContent = ''; });
        document.querySelectorAll('#formRegistro .boton-ojo').forEach(button => {
            const input = document.getElementById(button.dataset.target);
            if (input) input.type = 'password';
            button.setAttribute('aria-pressed','false'); button.setAttribute('aria-label','Mostrar contraseña');
            const icon = button.querySelector('i'); if (icon) { icon.classList.add('fa-eye'); icon.classList.remove('fa-eye-slash'); }
        });
        exitoEn('exitoRegistro', '¡Cuenta creada correctamente! Ya puedes iniciar sesión con tu correo y contraseña.');
        avisoEleven('¡Bienvenido a Eleven! Tu cuenta fue creada correctamente.');
    });
}

function configurarLogin() {
    const form = document.getElementById('formLogin');
    if (!form) return;
    const correo = document.getElementById('correoLogin');
    const password = document.getElementById('contrasenaLogin');
    form.addEventListener('submit', event => {
        event.preventDefault();
        const errorCorreo = document.getElementById('errorCorreoLogin');
        const errorPassword = document.getElementById('errorContrasenaLogin');
        const success = document.getElementById('exitoLogin');
        if (success) success.style.display = 'none';
        let valid = true;
        const email = correo.value.trim().toLowerCase();
        if (!email || !correoValido(email)) { setError(correo, errorCorreo, !email ? 'El correo es obligatorio.' : 'Ingresa un correo válido.'); valid = false; }
        else setError(correo, errorCorreo, '');
        if (!password.value) { setError(password, errorPassword, 'La contraseña es obligatoria.'); valid = false; }
        else setError(password, errorPassword, '');
        if (!valid) return;
       
        if (email === 'admin@eleven.com') {
            if (password.value !== 'ElevenAdmin2026!') {
                setError(password, errorPassword, 'La contraseña de administrador no coincide.');
                avisoEleven('Credenciales de administrador incorrectas.', 'error');
                return;
            }
            localStorage.setItem(ELEVEN_SESSION_KEY, JSON.stringify({ email: 'admin@eleven.com', name: 'Administrador Eleven', role: 'admin', signedInAt: new Date().toISOString() }));
            sessionStorage.setItem('elevenFlashV1', 'Bienvenido al panel de administración de Eleven.');
            avisoEleven('Acceso de administrador correcto. Abriendo el panel…');
            setTimeout(() => { window.location.href = 'admin.html'; }, 650);
            return;
        }
        const cuenta = leerCuentasEleven().find(item => item.email.toLowerCase() === email);
        if (!cuenta) {
            setError(correo, errorCorreo, 'No encontramos una cuenta con este correo. Regístrate primero.');
            avisoEleven('No existe una cuenta con ese correo. Crea tu cuenta para continuar.', 'error');
            return;
        }
        if (cuenta.status === 'inactive') {
            setError(correo, errorCorreo, 'Esta cuenta está inactiva. Contacta al administrador.');
            avisoEleven('Tu cuenta está inactiva. No puedes iniciar sesión por ahora.', 'error');
            return;
        }
        if (cuenta.password !== password.value) {
            setError(password, errorPassword, 'La contraseña no coincide con esta cuenta.');
            avisoEleven('La contraseña ingresada es incorrecta.', 'error');
            return;
        }
        localStorage.setItem(ELEVEN_SESSION_KEY, JSON.stringify({ email: cuenta.email, role: 'client', signedInAt: new Date().toISOString() }));
        if (success) { success.textContent = `¡Hola, ${cuenta.name}! Has iniciado sesión correctamente.`; success.style.display = 'block'; }
        sessionStorage.setItem('elevenFlashV1', `¡Hola, ${cuenta.name}! Has iniciado sesión correctamente.`);
        avisoEleven('Inicio de sesión correcto. Entrando a Eleven…');
        setTimeout(() => { window.location.href = 'index.html'; }, 700);
    });
}

function configurarRecuperacion() {
    const form = document.getElementById('formRecuperar');
    if (!form) return;
    const correo = document.getElementById('correoRecuperar');
    form.addEventListener('submit', event => {
        event.preventDefault();
        const email = correo.value.trim().toLowerCase();
        const error = document.getElementById('errorCorreoRecuperar');
        if (!email || !correoValido(email)) {
            setError(correo, error, !email ? 'El correo es obligatorio.' : 'Ingresa un correo válido.');
            return;
        }
        setError(correo, error, '');
        const accountExists = leerCuentasEleven().some(account => account.email.toLowerCase() === email);
        exitoEn('exitoRecuperar', accountExists
            ? 'La cuenta existe. En esta versión de demostración, el restablecimiento se debe realizar desde el perfil o con apoyo del administrador.'
            : 'No encontramos una cuenta registrada con ese correo.');
        avisoEleven(accountExists ? 'Solicitud revisada. Recuerda que esta demo no envía correos reales.' : 'No hay una cuenta registrada con ese correo.', accountExists ? 'info' : 'error');
    });
}

function configurarPerfil() {
    const form = document.getElementById('profileForm');
    if (!form) return;
    form.addEventListener('submit', event => {
        event.preventDefault();
        const session = (() => { try { return JSON.parse(localStorage.getItem(ELEVEN_SESSION_KEY)); } catch (_) { return null; } })();
        if (!session?.email) { window.location.href = 'login.html'; return; }
        const accounts = leerCuentasEleven();
        const index = accounts.findIndex(a => a.email.toLowerCase() === session.email.toLowerCase());
        if (index < 0) { window.location.href = 'login.html'; return; }
        const account = accounts[index];
        const name = document.getElementById('profileName');
        const phone = document.getElementById('profilePhone');
        const oldPassword = document.getElementById('profileOldPassword');
        const newPassword = document.getElementById('profileNewPassword');
        let valid = true;
        const nameValue = name.value.trim();
        if (!nameValue || !nombreValido(nameValue)) { setError(name, 'profileNameError', 'Ingresa un nombre válido.'); valid = false; }
        else setError(name, 'profileNameError', '');
        if (!telefonoValido(phone.value.trim())) { setError(phone, 'profilePhoneError', 'El teléfono debe tener 10 dígitos y comenzar por 3.'); valid = false; }
        else setError(phone, 'profilePhoneError', '');
        if (newPassword.value) {
            if (oldPassword.value !== account.password) { setError(oldPassword, 'profileOldPasswordError', 'La contraseña actual no coincide.'); valid = false; }
            else setError(oldPassword, 'profileOldPasswordError', '');
            if (!contrasenaValida(newPassword.value)) { setError(newPassword, 'profileNewPasswordError', 'Usa 8 caracteres como mínimo, mayúscula, minúscula y número.'); valid = false; }
            else setError(newPassword, 'profileNewPasswordError', '');
        } else {
            setError(oldPassword, 'profileOldPasswordError', ''); setError(newPassword, 'profileNewPasswordError', '');
        }
        if (!valid) return;
        account.name = nameValue;
        account.phone = phone.value.trim();
        if (newPassword.value) account.password = newPassword.value;
        accounts[index] = account; guardarCuentasEleven(accounts);
        oldPassword.value = ''; newPassword.value = '';
        exitoEn('profileSuccess', 'Tus datos se actualizaron correctamente.');
        avisoEleven('Perfil actualizado correctamente.');
        window.ElevenStore?.updateHeader();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    configurarOjosPassword();
    configurarRegistro();
    configurarLogin();
    configurarRecuperacion();
    configurarPerfil();
});
