
(() => {
  const KEYS = { accounts: 'elevenAccountsV1', session: 'elevenSessionV1', cart: 'elevenCartV1', age: 'elevenAdultAcceptedSessionV1', flash: 'elevenFlashV1' };
  const ADMIN_EMAIL = 'admin@eleven.com';
  const readJSON = (key, fallback) => { try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch (_) { return fallback; } };
  const accounts = () => readJSON(KEYS.accounts, []);
  const getSession = () => readJSON(KEYS.session, null);
  const currentAccount = () => {
    const session = getSession();
    if (!session?.email) return null;
    if (session.role === 'admin' && session.email.toLowerCase() === ADMIN_EMAIL) return { email: ADMIN_EMAIL, name: 'Administrador Eleven', role: 'admin', status: 'active' };
    const account = accounts().find(a => String(a.email).toLowerCase() === String(session.email).toLowerCase());
    if (!account || account.status === 'inactive') return null;
    if (!account.status) account.status = 'active';
    return { ...account, role: 'client' };
  };
  const writeCart = items => localStorage.setItem(KEYS.cart, JSON.stringify(items));
  const getCart = () => readJSON(KEYS.cart, []);
  const money = amount => window.ElevenData?.money(amount) || new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }).format(amount || 0);
  const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));

  function ensureToastRegion() {
    let region = document.querySelector('.eleven-toast-region');
    if (!region) { region = document.createElement('div'); region.className = 'eleven-toast-region'; region.setAttribute('aria-live', 'polite'); region.setAttribute('aria-atomic', 'false'); document.body.appendChild(region); }
    return region;
  }
  function notify(message, type = 'success') {
    const region = ensureToastRegion(); const toast = document.createElement('div'); toast.className = `eleven-toast ${type}`;
    const icon = type === 'error' ? 'fa-circle-exclamation' : type === 'info' ? 'fa-circle-info' : 'fa-circle-check';
    const iconEl = document.createElement('i'); iconEl.className = `fa-solid ${icon}`;
    const text = document.createElement('span'); text.textContent = message; toast.append(iconEl, text); region.appendChild(toast); window.setTimeout(() => toast.remove(), 4300);
  }
  function makeOverlay(className = '') {
    const overlay = document.createElement('div'); overlay.className = `eleven-overlay ${className}`.trim();
    overlay.addEventListener('click', event => { if (event.target === overlay && !overlay.classList.contains('age-overlay')) overlay.remove(); });
    return overlay;
  }
  function showAgeGate() {
    const navType = performance.getEntriesByType?.('navigation')?.[0]?.type;
    // La aceptación dura mientras se navega por la tienda; al recargar se vuelve a solicitar.
    if (navType === 'reload') sessionStorage.removeItem(KEYS.age);
    if (sessionStorage.getItem(KEYS.age) === 'yes') return;
    const overlay = makeOverlay('age-overlay'); overlay.id = 'eleven-age-gate';
    overlay.innerHTML = `<section class="eleven-dialog age-dialog" role="dialog" aria-modal="true" aria-labelledby="age-title">
      <div class="age-brand-logo"><img src="imgs/eleven-emblema.png" alt="Logo de Licorera Eleven"></div>
      <p class="dialog-kicker">BIENVENIDO A ELEVEN</p><h2 id="age-title">Un brindis es para adultos.</h2>
      <p>Confirma que tienes 18 años o más para entrar a nuestra licorería. Disfruta siempre con responsabilidad.</p>
      <div class="age-responsible">El exceso de alcohol es perjudicial para la salud.</div>
      <div class="dialog-actions"><button type="button" class="btn btn-primary" id="age-yes"><i class="fa-solid fa-check"></i> Sí, soy mayor de 18</button><button type="button" class="dialog-no" id="age-no">No, soy menor de edad</button></div>
    </section>`;
    document.body.appendChild(overlay);
    overlay.querySelector('#age-yes').addEventListener('click', () => {
      sessionStorage.setItem(KEYS.age, 'yes'); overlay.remove(); const flash = sessionStorage.getItem(KEYS.flash);
      if (flash) { sessionStorage.removeItem(KEYS.flash); notify(flash); }
    });
    overlay.querySelector('#age-no').addEventListener('click', () => {
      overlay.querySelector('.eleven-dialog').innerHTML = `<div class="age-brand-logo"><img src="imgs/eleven-emblema.png" alt="Logo de Licorera Eleven"></div><div class="dialog-icon"><i class="fa-solid fa-lock"></i></div><h2>Acceso restringido</h2><p>Lo sentimos. Esta tienda está destinada exclusivamente a personas mayores de 18 años.</p><div class="age-responsible">Cierra esta página y vuelve cuando cumplas la edad legal.</div>`;
    });
  }

  function updateHeader() {
    const user = currentAccount(); const accountLink = document.getElementById('account-link'); const logout = document.getElementById('logout-button');
    if (accountLink) {
      accountLink.href = user ? (user.role === 'admin' ? 'admin.html' : 'perfil.html') : 'login.html';
      accountLink.innerHTML = user ? (user.role === 'admin' ? '<i class="fa-solid fa-gauge-high"></i> <span>Administración</span>' : '<i class="fa-regular fa-user"></i> <span>Mi perfil</span>') : '<i class="fa-regular fa-user"></i> <span>Iniciar sesión</span>';
      accountLink.title = user ? `Sesión de ${user.name}` : 'Iniciar sesión';
    }
    if (logout) logout.hidden = !user;
    updateCartBadge();
  }
  function updateCartBadge() { const count = getCart().reduce((total, item) => total + Number(item.quantity || 0), 0); document.querySelectorAll('#cart-badge').forEach(node => node.textContent = String(count)); }
  function authRequired() {
    const overlay = makeOverlay('auth-overlay'); overlay.innerHTML = `<section class="eleven-dialog" role="dialog" aria-modal="true" aria-labelledby="auth-required-title"><div class="dialog-icon"><i class="fa-solid fa-user-lock"></i></div><h2 id="auth-required-title">Inicia sesión primero</h2><p>Para agregar productos y usar tu carrito necesitas entrar a una cuenta de cliente activa.</p><div class="dialog-actions"><a class="btn btn-primary" href="login.html">Iniciar sesión</a><button type="button" class="dialog-no" data-close-dialog>Seguir explorando</button></div></section>`;
    overlay.querySelector('[data-close-dialog]').addEventListener('click', () => overlay.remove()); document.body.appendChild(overlay);
  }
  function syncCartWithInventory() {
    if (!window.ElevenData) return;
    const inventory = window.ElevenData.getProducts();
    // Compatibilidad con carritos guardados en versiones anteriores que no tenían productId.
    const items = getCart().map(item => {
      const product = inventory.find(p => p.id === item.productId || p.id === item.id) || inventory.find(p => String(p.name).trim().toLowerCase() === String(item.name).trim().toLowerCase());
      return product ? { ...item, id: product.id, productId: product.id, name: product.name, price: Number(product.price) } : item;
    });
    writeCart(items);
  }
  function showCart() {
    const customer = currentAccount();
    if (!customer || customer.role !== 'client') { authRequired(); return; }
    syncCartWithInventory();
    const nameParts = String(customer.name || '').trim().split(/\s+/).filter(Boolean);
    const firstName = nameParts.shift() || '';
    const lastName = nameParts.join(' ');
    const overlay = makeOverlay('cart-overlay');
    overlay.innerHTML = `<section class="eleven-dialog cart-dialog" role="dialog" aria-modal="true" aria-labelledby="cart-title">
      <button class="cart-close" type="button" aria-label="Cerrar carrito"><i class="fa-solid fa-xmark"></i></button>
      <div class="dialog-icon"><i class="fa-solid fa-basket-shopping"></i></div><h2 id="cart-title">Tu carrito Eleven</h2><p class="cart-caption">Revisa tu selección y completa los datos de entrega.</p>
      <div id="cart-review">
        <div class="cart-items" id="cart-items"></div>
        <div class="cart-total"><span>Total estimado de productos</span><strong id="cart-total-value">$ 0</strong></div>
        <div class="cart-bottom-actions"><button type="button" class="dialog-no" id="cart-clear">Vaciar carrito</button><button type="button" class="btn btn-primary" id="cart-go-checkout">Continuar a entrega y pago</button></div>
      </div>
      <form id="checkout-form" class="checkout-form" hidden>
        <p class="checkout-heading"><i class="fa-solid fa-truck-fast"></i> Datos de entrega</p>
        <div class="checkout-grid">
          <label>Nombre<input name="firstName" id="checkout-first-name" value="${esc(firstName)}" autocomplete="given-name" required maxlength="70"></label>
          <label>Apellido<input name="lastName" id="checkout-last-name" value="${esc(lastName)}" autocomplete="family-name" required maxlength="70"></label>
          <label class="checkout-full">Correo asociado a tu cuenta<input name="email" id="checkout-email" type="email" value="${esc(customer.email)}" readonly required></label>
          <label class="checkout-full">Dirección de entrega<input name="address" id="checkout-address" value="${esc(customer.address || '')}" autocomplete="street-address" placeholder="Calle, carrera, número, apto..." required maxlength="140"></label>
          <label>Barrio<input name="neighborhood" id="checkout-neighborhood" value="${esc(customer.neighborhood || '')}" autocomplete="address-level3" required maxlength="70"></label>
          <label>Localidad / municipio<input name="locality" id="checkout-locality" value="${esc(customer.locality || '')}" autocomplete="address-level2" required maxlength="70"></label>
          <label class="checkout-full">Teléfono de contacto<input name="phone" id="checkout-phone" type="tel" value="${esc(customer.phone || '')}" autocomplete="tel" inputmode="tel" required minlength="7" maxlength="20" pattern="[0-9+() -]{7,20}"></label>
        </div>
        <p class="checkout-heading"><i class="fa-regular fa-credit-card"></i> Método de pago</p>
        <div class="payment-options">
          <label class="payment-option"><input type="radio" name="paymentMethod" value="Pago contra entrega" checked><span><i class="fa-solid fa-money-bill-wave"></i><strong>Contraentrega</strong><small>Pago al recibir el pedido.</small></span></label>
          <label class="payment-option"><input type="radio" name="paymentMethod" value="Transferencia / Nequi (coordinar)"><span><i class="fa-solid fa-mobile-screen-button"></i><strong>Transferencia / Nequi</strong><small>El pago se coordinaría después de confirmar el pedido.</small></span></label>
          <label class="payment-option"><input type="radio" name="paymentMethod" value="PSE (simulación)"><span><i class="fa-solid fa-building-columns"></i><strong>PSE</strong><small>Opción ilustrativa; no abre un portal bancario.</small></span></label>
        </div>
        <p class="checkout-demo-note"><i class="fa-solid fa-circle-info"></i> Pedido de demostración: no se realiza ningún cobro y la cobertura/costo del domicilio debe confirmarse por el negocio.</p>
        <div class="cart-bottom-actions checkout-actions"><button type="button" class="dialog-no" id="checkout-back">Volver al carrito</button><button type="submit" class="btn btn-primary">Confirmar pedido</button></div>
      </form>
      <small class="demo-warning">Esta tienda local no procesa pagos reales.</small>
    </section>`;
    document.body.appendChild(overlay);
    overlay.querySelector('.cart-close').addEventListener('click', () => overlay.remove());
    overlay.querySelector('#cart-clear').addEventListener('click', () => { writeCart([]); renderCart(overlay); updateCartBadge(); notify('Tu carrito quedó vacío.', 'info'); });
    overlay.querySelector('#cart-go-checkout').addEventListener('click', () => {
      if (!getCart().length) { notify('Agrega al menos un producto para continuar.', 'info'); return; }
      overlay.querySelector('#cart-review').hidden = true;
      overlay.querySelector('#checkout-form').hidden = false;
      overlay.querySelector('#checkout-first-name').focus();
      overlay.querySelector('.cart-dialog').scrollTop = 0;
    });
    overlay.querySelector('#checkout-back').addEventListener('click', () => { overlay.querySelector('#checkout-form').hidden = true; overlay.querySelector('#cart-review').hidden = false; });
    overlay.querySelector('#checkout-form').addEventListener('submit', event => { event.preventDefault(); registerSale(overlay, new FormData(event.currentTarget)); });
    renderCart(overlay);
  }

  function renderCart(overlay) {
    const list = overlay.querySelector('#cart-items'); const items = getCart(); list.replaceChildren();
    if (!items.length) list.innerHTML = '<div class="cart-empty"><i class="fa-solid fa-basket-shopping"></i>Tu carrito está esperando algo especial.</div>';
    let total = 0;
    items.forEach(item => {
      const lineTotal = item.price * item.quantity; total += lineTotal;
      const row = document.createElement('div'); row.className = 'cart-row';
      row.innerHTML = `<div><strong>${esc(item.name)}</strong><small>${money(item.price)} por unidad</small></div><div class="cart-qty"><button type="button" data-action="decrease" aria-label="Restar una unidad">−</button><span>${Number(item.quantity)}</span><button type="button" data-action="increase" aria-label="Sumar una unidad">+</button></div><strong class="cart-line-total">${money(lineTotal)}</strong><button type="button" class="cart-remove" data-action="remove" aria-label="Eliminar producto"><i class="fa-solid fa-trash"></i></button>`;
      row.querySelectorAll('[data-action]').forEach(button => button.addEventListener('click', () => {
        const action = button.dataset.action; const fresh = getCart(); const found = fresh.find(p => p.id === item.id); if (!found) return;
        if (action === 'increase') {
          const product = window.ElevenData?.getProducts().find(p => p.id === found.productId);
          if (product && found.quantity >= Number(product.stock)) { notify('No hay más unidades disponibles en inventario.', 'error'); return; }
          found.quantity += 1;
        }
        if (action === 'decrease') found.quantity -= 1;
        if (action === 'remove' || found.quantity <= 0) writeCart(fresh.filter(p => p.id !== item.id)); else writeCart(fresh);
        renderCart(overlay); updateCartBadge();
      }));
      list.appendChild(row);
    });
    overlay.querySelector('#cart-total-value').textContent = money(total);
  }
  function registerSale(overlay, formData) {
    syncCartWithInventory();
    const items = getCart(); if (!items.length) { notify('Agrega al menos un producto para continuar.', 'info'); return; }
    const customer = currentAccount(); if (!customer || customer.role !== 'client') { authRequired(); overlay.remove(); return; }
    const form = overlay.querySelector('#checkout-form');
    if (!form.checkValidity()) { form.reportValidity(); return; }
    const delivery = Object.fromEntries(formData.entries());
    if (String(delivery.email || '').toLowerCase() !== String(customer.email).toLowerCase()) { notify('El correo de entrega debe corresponder a tu cuenta activa.', 'error'); return; }
    const products = window.ElevenData?.getProducts() || [];
    for (const line of items) {
      const product = products.find(p => p.id === line.productId);
      if (!product) { notify(`El producto ${line.name} ya no está disponible. Retíralo del carrito.`, 'error'); return; }
      if (!product.active || Number(product.stock) < Number(line.quantity)) { notify(`Stock insuficiente para ${line.name}. Ajusta el carrito.`, 'error'); return; }
    }
    items.forEach(line => { const product = products.find(p => p.id === line.productId); if (product) product.stock = Math.max(0, Number(product.stock) - Number(line.quantity)); });
    window.ElevenData?.saveProducts(products);
    const customerName = `${String(delivery.firstName || '').trim()} ${String(delivery.lastName || '').trim()}`.trim();
    const sale = {
      id: `V-${Date.now()}`, date: new Date().toISOString(), customerName,
      customerFirstName: String(delivery.firstName || '').trim(), customerLastName: String(delivery.lastName || '').trim(),
      customerEmail: customer.email, phone: String(delivery.phone || '').trim(),
      deliveryAddress: String(delivery.address || '').trim(), neighborhood: String(delivery.neighborhood || '').trim(),
      locality: String(delivery.locality || '').trim(), paymentMethod: String(delivery.paymentMethod || 'Pago contra entrega'),
      items: items.map(item => ({ ...item })), total: items.reduce((sum, item) => sum + item.price * item.quantity, 0),
      status: 'Pedido recibido (demo)', paymentStatus: 'Pendiente (demo)'
    };
    const sales = window.ElevenData?.getSales() || []; sales.unshift(sale); window.ElevenData?.saveSales(sales); writeCart([]); updateCartBadge(); overlay.remove();
    notify(`Pedido ${sale.id} registrado. No se realizó ningún cobro; el pago seleccionado es ${sale.paymentMethod}.`, 'success');
  }

  function cardHTML(product) {
    const unavailable = !product.active || Number(product.stock) <= 0;
    const img = product.image ? `<img src="${esc(product.image)}" alt="${esc(product.name)}" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.hidden=false"><i class="fa-solid fa-wine-bottle fallback-icon" hidden></i>` : '<i class="fa-solid fa-wine-bottle fallback-icon"></i>';
    return `<article class="product-card" data-product-id="${esc(product.id)}" data-category="${esc(product.category)}" data-title="${esc(product.name)}"><div class="product-img product-img-photo">${img}</div><div class="product-info"><span class="product-tag">${unavailable ? 'Agotado' : `${Number(product.stock)} en stock`}</span><h3 class="product-title">${esc(product.name)}</h3><p class="product-desc">${esc(product.description)}</p><div class="product-footer"><span class="product-price">${money(product.price)}</span></div><button type="button" class="btn btn-primary btn-add-cart" ${unavailable ? 'disabled' : ''}><i class="fa-solid fa-cart-shopping"></i> ${unavailable ? 'No disponible' : 'Agregar al carrito'}</button></div></article>`;
  }
  function renderStoreProducts() {
    if (!window.ElevenData) return;
    const all = window.ElevenData.getProducts();
    const catalog = document.getElementById('product-grid');
    const homeGrid = document.getElementById('home-product-grid');
    if (catalog) catalog.innerHTML = all.filter(p => p.active).map(cardHTML).join('') || '<p class="catalog-empty-state">No hay productos activos en este momento.</p>';
    if (homeGrid) homeGrid.innerHTML = all.filter(p => p.active).slice(0, 3).map(cardHTML).join('') || '<p class="catalog-empty-state">Pronto encontrarás productos destacados.</p>';
  }
  function setupCatalogFilters() {
    const cards = [...document.querySelectorAll('#product-grid .product-card')]; if (!cards.length) return;
    const pills = [...document.querySelectorAll('.category-pills .pill')]; const search = document.getElementById('input-search'); let activeCategory = 'Todos';
    const apply = () => {
      const query = (search?.value || '').trim().toLocaleLowerCase('es'); let visible = 0;
      cards.forEach(card => { const categoryMatch = activeCategory === 'Todos' || card.dataset.category === activeCategory; const textMatch = `${card.dataset.title || ''} ${card.querySelector('.product-desc')?.textContent || ''}`.toLocaleLowerCase('es').includes(query); const show = categoryMatch && textMatch; card.hidden = !show; if (show) visible += 1; });
      let empty = document.getElementById('catalog-empty-state'); if (!visible) { if (!empty) { empty = document.createElement('p'); empty.id = 'catalog-empty-state'; empty.className = 'catalog-empty-state'; document.getElementById('product-grid')?.appendChild(empty); } empty.textContent = 'No encontramos productos con esos filtros. Prueba otra búsqueda.'; empty.hidden = false; } else if (empty) empty.hidden = true;
    };
    pills.forEach(pill => pill.addEventListener('click', () => { activeCategory = pill.dataset.category || 'Todos'; pills.forEach(p => p.classList.toggle('active', p === pill)); apply(); })); search?.addEventListener('input', apply);
    const requestedCategory = new URLSearchParams(window.location.search).get('categoria'); if (requestedCategory && pills.some(p => p.dataset.category === requestedCategory)) { activeCategory = requestedCategory; pills.forEach(p => p.classList.toggle('active', p.dataset.category === activeCategory)); } apply();
  }
  function addProductFromCard(card) {
    const user = currentAccount(); if (!user || user.role !== 'client') { authRequired(); return; }
    const productId = card.dataset.productId; const stored = window.ElevenData?.getProducts().find(p => p.id === productId);
    const name = stored?.name || (card.querySelector('.product-title')?.textContent || 'Producto Eleven').trim(); const price = Number(stored?.price ?? Number((card.querySelector('.product-price')?.textContent || '0').replace(/[^\d]/g, ''))); const stock = Number(stored?.stock ?? 99999);
    const items = getCart(); const id = productId || `${name.toLocaleLowerCase('es')}-${price}`; const existing = items.find(item => item.id === id);
    if (!stored?.active && stored) { notify('Este producto no está disponible.', 'error'); return; }
    if (stock <= 0 || (existing && existing.quantity >= stock)) { notify('No quedan unidades disponibles para agregar.', 'error'); return; }
    if (existing) existing.quantity += 1; else items.push({ id, productId: productId || null, name, price, quantity: 1 });
    writeCart(items); updateCartBadge(); notify(`${name} se agregó al carrito.`, 'success');
  }
  function setupCartControls() {
    document.querySelectorAll('#cart-open').forEach(link => link.addEventListener('click', event => { event.preventDefault(); showCart(); }));
    document.querySelectorAll('.btn-add-cart').forEach(button => button.addEventListener('click', () => { const card = button.closest('.product-card'); if (card) addProductFromCard(card); }));
    setupCatalogFilters();
  }
  function setupLogout() {
    document.getElementById('logout-button')?.addEventListener('click', () => { localStorage.removeItem(KEYS.session); sessionStorage.setItem(KEYS.flash, 'Has cerrado sesión correctamente. ¡Gracias por visitar Eleven!'); updateHeader(); window.location.href = 'index.html'; });
  }
  function setupProfileGuard() {
    if (!/perfil\.html$/i.test(window.location.pathname)) return; const user = currentAccount();
    if (!user || user.role !== 'client') { sessionStorage.setItem(KEYS.flash, 'Debes iniciar sesión con una cuenta de cliente activa para ver tu perfil.'); window.location.replace('login.html'); return; }
    const name = document.getElementById('profileName'); const email = document.getElementById('profileEmail'); const phone = document.getElementById('profilePhone'); const documentInput = document.getElementById('profileDocument');
    if (name) name.value = user.name || ''; if (email) email.value = user.email || ''; if (phone) phone.value = user.phone || ''; if (documentInput) documentInput.value = user.document || '';
  }
  document.addEventListener('DOMContentLoaded', () => {
    renderStoreProducts(); updateHeader(); setupCartControls(); setupLogout(); setupProfileGuard(); showAgeGate();
    const flash = sessionStorage.getItem(KEYS.flash); if (flash && sessionStorage.getItem(KEYS.age) === 'yes') { sessionStorage.removeItem(KEYS.flash); notify(flash, 'success'); }
  });
  window.ElevenStore = { notify, currentAccount, getCart, isLoggedIn: () => Boolean(currentAccount()), updateHeader, registerSale };
})();
