(() => {
  const ADMIN_EMAIL = 'admin@eleven.com';
  const SESSION_KEY = 'elevenSessionV1';
  const $ = id => document.getElementById(id);
  const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
  const money = value => window.ElevenData.money(value);
  let activeReportSales = [];

  function session() { try { return JSON.parse(localStorage.getItem(SESSION_KEY)); } catch (_) { return null; } }
  function guard() {
    const s = session();
    if (!s || s.role !== 'admin' || String(s.email).toLowerCase() !== ADMIN_EMAIL) { window.location.replace('login.html'); return false; }
    return true;
  }
  function toast(message, type = 'success') {
    let region = document.querySelector('.eleven-toast-region');
    if (!region) { region = document.createElement('div'); region.className = 'eleven-toast-region'; document.body.appendChild(region); }
    const node = document.createElement('div'); node.className = `eleven-toast ${type}`;
    const icon = document.createElement('i'); icon.className = `fa-solid ${type === 'error' ? 'fa-circle-exclamation' : type === 'info' ? 'fa-circle-info' : 'fa-circle-check'}`;
    const text = document.createElement('span'); text.textContent = message; node.append(icon, text); region.appendChild(node); setTimeout(() => node.remove(), 4200);
  }
  function showPanel(name) {
    document.querySelectorAll('.admin-panel').forEach(panel => panel.classList.toggle('active', panel.id === `panel-${name}`));
    document.querySelectorAll('.admin-nav').forEach(button => button.classList.toggle('active', button.dataset.panel === name));
    const panel = $(`panel-${name}`); if (panel) window.scrollTo({ top: 0, behavior: 'smooth' });
  }
  function products() { return window.ElevenData.getProducts(); }
  function recipes() { return window.ElevenData.getRecipes(); }
  function users() { return window.ElevenData.getAccounts().map(user => ({ role: 'client', status: 'active', ...user })); }
  function sales() { return window.ElevenData.getSales(); }
  function imageHTML(src, name) {
    return src ? `<img src="${esc(src)}" alt="${esc(name)}" onerror="this.onerror=null;this.src='imgs/eleven-emblema.png'">` : `<img src="imgs/eleven-emblema.png" alt="${esc(name)}">`;
  }

  async function fileToOptimizedDataURL(file) {
    if (!file) return '';
    if (!file.type.startsWith('image/')) throw new Error('Selecciona un archivo de imagen válido.');
    if (file.size > 8 * 1024 * 1024) throw new Error('La imagen supera 8 MB. Elige una imagen más liviana.');
    const bitmap = await createImageBitmap(file);
    const maxEdge = 1000; const ratio = Math.min(1, maxEdge / Math.max(bitmap.width, bitmap.height));
    const canvas = document.createElement('canvas'); canvas.width = Math.max(1, Math.round(bitmap.width * ratio)); canvas.height = Math.max(1, Math.round(bitmap.height * ratio));
    const ctx = canvas.getContext('2d'); ctx.drawImage(bitmap, 0, 0, canvas.width, canvas.height); bitmap.close?.();
    return canvas.toDataURL('image/jpeg', 0.78);
  }
  async function selectedImage(fileInputId, urlInputId, form, fallback = '') {
    const file = $(fileInputId)?.files?.[0];
    if (file) return fileToOptimizedDataURL(file);
    const typed = $(urlInputId)?.value.trim();
    return typed || form.dataset.currentImage || fallback;
  }
  function fmtDate(iso) {
    if (!iso) return '—'; const date = new Date(iso);
    return Number.isNaN(date.getTime()) ? '—' : date.toLocaleString('es-CO', { dateStyle: 'medium', timeStyle: 'short' });
  }
  function statusLabel(active) { return `<span class="status-pill ${active ? 'active' : 'inactive'}">${active ? 'Activo' : 'Inactivo'}</span>`; }

  function renderProducts() {
    const search = ($('product-search')?.value || '').trim().toLowerCase();
    const list = products().filter(p => `${p.name} ${p.category} ${p.description}`.toLowerCase().includes(search));
    $('product-count').textContent = `${list.length} producto${list.length === 1 ? '' : 's'}`;
    $('products-table-body').innerHTML = list.map(p => `<tr>
      <td><div class="admin-product-cell">${imageHTML(p.image, p.name)}<span><strong>${esc(p.name)}</strong><small>${esc(p.description)}</small></span></div></td>
      <td>${esc(p.category)}</td><td><strong>${money(p.price)}</strong></td><td>${Number(p.stock)} ${Number(p.stock) <= 5 ? '<span class="status-pill low">Bajo</span>' : ''}</td><td>${statusLabel(p.active !== false)}</td>
      <td><div class="admin-actions"><button class="admin-icon-button" data-edit-product="${esc(p.id)}" title="Editar producto" aria-label="Editar producto"><i class="fa-solid fa-pen"></i></button><button class="admin-icon-button" data-toggle-product="${esc(p.id)}" title="${p.active === false ? 'Activar' : 'Desactivar'} producto" aria-label="Cambiar estado"><i class="fa-solid ${p.active === false ? 'fa-eye' : 'fa-eye-slash'}"></i></button><button class="admin-icon-button danger" data-delete-product="${esc(p.id)}" title="Eliminar producto" aria-label="Eliminar producto"><i class="fa-solid fa-trash"></i></button></div></td>
    </tr>`).join('') || '<tr><td colspan="6"><div class="admin-empty">No hay productos que coincidan con tu búsqueda.</div></td></tr>';
  }
  function openProductForm(product = null) {
    const form = $('product-form'); form.hidden = false; form.dataset.currentImage = product?.image || '';
    $('product-form-title').textContent = product ? 'Editar producto' : 'Agregar producto'; $('product-id').value = product?.id || '';
    $('product-name').value = product?.name || ''; $('product-category').value = product?.category || 'Cerveza'; $('product-price').value = product?.price ?? ''; $('product-stock').value = product?.stock ?? 0; $('product-description').value = product?.description || '';
    $('product-image-url').value = product?.image && !product.image.startsWith('data:') ? product.image : ''; $('product-image-file').value = ''; $('product-active').checked = product ? product.active !== false : true;
    form.scrollIntoView({ behavior: 'smooth', block: 'start' }); $('product-name').focus({ preventScroll: true });
  }
  function hideForm(id) { const form = $(id); if (form) { form.hidden = true; form.reset(); delete form.dataset.currentImage; } }
  async function saveProduct(event) {
    event.preventDefault();
    try {
      const list = products(); const id = $('product-id').value || `p-${Date.now()}`; const prior = list.find(p => p.id === id);
      const image = await selectedImage('product-image-file', 'product-image-url', $('product-form'), prior?.image || '');
      const product = { id, name: $('product-name').value.trim(), category: $('product-category').value, price: Math.round(Number($('product-price').value)), stock: Math.max(0, Math.floor(Number($('product-stock').value))), description: $('product-description').value.trim(), image, active: $('product-active').checked };
      const index = list.findIndex(p => p.id === id); if (index >= 0) list[index] = product; else list.unshift(product);
      window.ElevenData.saveProducts(list); hideForm('product-form'); renderAll(); toast(index >= 0 ? 'Producto actualizado y sincronizado con la tienda.' : 'Producto creado y publicado en la tienda.');
    } catch (error) { toast(error.message || 'No se pudo guardar la imagen.', 'error'); }
  }
  function productAction(event) {
    const edit = event.target.closest('[data-edit-product]'); const toggle = event.target.closest('[data-toggle-product]'); const del = event.target.closest('[data-delete-product]');
    if (edit) { const p = products().find(item => item.id === edit.dataset.editProduct); if (p) openProductForm(p); }
    if (toggle) { const list = products(); const p = list.find(item => item.id === toggle.dataset.toggleProduct); if (!p) return; p.active = p.active === false; window.ElevenData.saveProducts(list); renderAll(); toast(p.active ? 'Producto activado.' : 'Producto desactivado de la tienda.', 'info'); }
    if (del) { const p = products().find(item => item.id === del.dataset.deleteProduct); if (!p || !confirm(`¿Eliminar definitivamente “${p.name}” del inventario? Los pedidos históricos conservarán sus datos.`)) return; window.ElevenData.saveProducts(products().filter(item => item.id !== p.id)); renderAll(); toast('Producto eliminado del inventario.', 'info'); }
  }

  function renderRecipes() {
    const list = recipes();
    $('recipes-admin-grid').innerHTML = list.map(r => `<article class="managed-recipe">${imageHTML(r.image, r.name)}<div class="managed-recipe-body"><div class="recipe-meta">${esc(r.category)} · ${esc(r.time || '5 min')} · ${r.active === false ? 'INACTIVA' : 'ACTIVA'}</div><h3>${esc(r.name)}</h3><p>${esc(r.description)}</p><p><strong>Ingredientes:</strong> ${esc((r.ingredients || []).join(', '))}</p><div class="managed-recipe-actions"><button class="admin-icon-button" data-edit-recipe="${esc(r.id)}" aria-label="Editar receta" title="Editar receta"><i class="fa-solid fa-pen"></i></button><button class="admin-icon-button" data-toggle-recipe="${esc(r.id)}" aria-label="Cambiar estado" title="Activar/desactivar"><i class="fa-solid ${r.active === false ? 'fa-eye' : 'fa-eye-slash'}"></i></button><button class="admin-icon-button danger" data-delete-recipe="${esc(r.id)}" aria-label="Eliminar receta" title="Eliminar receta"><i class="fa-solid fa-trash"></i></button></div></div></article>`).join('') || '<div class="admin-card admin-empty">Todavía no hay recetas. Agrega la primera con el botón superior.</div>';
  }
  function openRecipeForm(recipe = null) {
    const form = $('recipe-form'); form.hidden = false; form.dataset.currentImage = recipe?.image || '';
    $('recipe-form-title').textContent = recipe ? 'Editar receta' : 'Agregar receta'; $('recipe-id').value = recipe?.id || '';
    $('recipe-name').value = recipe?.name || ''; $('recipe-category').value = recipe?.category || 'Clásicos'; $('recipe-description').value = recipe?.description || ''; $('recipe-ingredients').value = (recipe?.ingredients || []).join('\n'); $('recipe-preparation').value = recipe?.preparation || ''; $('recipe-glass').value = recipe?.glass || ''; $('recipe-time').value = recipe?.time || ''; $('recipe-image-url').value = recipe?.image && !recipe.image.startsWith('data:') ? recipe.image : ''; $('recipe-image-file').value = ''; $('recipe-active').checked = recipe ? recipe.active !== false : true;
    form.scrollIntoView({ behavior: 'smooth', block: 'start' }); $('recipe-name').focus({ preventScroll: true });
  }
  async function saveRecipe(event) {
    event.preventDefault();
    try {
      const list = recipes(); const id = $('recipe-id').value || `r-${Date.now()}`; const prior = list.find(r => r.id === id);
      const image = await selectedImage('recipe-image-file', 'recipe-image-url', $('recipe-form'), prior?.image || 'imgs/coctel 4.jpg');
      const recipe = { id, name: $('recipe-name').value.trim(), category: $('recipe-category').value, description: $('recipe-description').value.trim(), ingredients: $('recipe-ingredients').value.split('\n').map(value => value.trim()).filter(Boolean), preparation: $('recipe-preparation').value.trim(), glass: $('recipe-glass').value.trim() || 'A elección', time: $('recipe-time').value.trim() || '5 min', image, active: $('recipe-active').checked };
      const index = list.findIndex(r => r.id === id); if (index >= 0) list[index] = recipe; else list.unshift(recipe);
      window.ElevenData.saveRecipes(list); hideForm('recipe-form'); renderRecipes(); toast(index >= 0 ? 'Receta actualizada en el recetario.' : 'Nueva receta agregada al recetario.');
    } catch (error) { toast(error.message || 'No se pudo guardar la imagen.', 'error'); }
  }
  function recipeAction(event) {
    const edit = event.target.closest('[data-edit-recipe]'); const toggle = event.target.closest('[data-toggle-recipe]'); const del = event.target.closest('[data-delete-recipe]');
    if (edit) { const r = recipes().find(item => item.id === edit.dataset.editRecipe); if (r) openRecipeForm(r); }
    if (toggle) { const list = recipes(); const r = list.find(item => item.id === toggle.dataset.toggleRecipe); if (!r) return; r.active = r.active === false; window.ElevenData.saveRecipes(list); renderRecipes(); toast(r.active ? 'Receta activada.' : 'Receta desactivada del recetario.', 'info'); }
    if (del) { const r = recipes().find(item => item.id === del.dataset.deleteRecipe); if (!r || !confirm(`¿Eliminar la receta “${r.name}”?`)) return; window.ElevenData.saveRecipes(recipes().filter(item => item.id !== r.id)); renderRecipes(); toast('Receta eliminada.', 'info'); }
  }

  function renderUsers() {
    const term = ($('user-search')?.value || '').trim().toLowerCase();
    const list = users().filter(u => `${u.name || ''} ${u.email || ''} ${u.phone || ''}`.toLowerCase().includes(term));
    $('users-count').textContent = `${list.length} usuario${list.length === 1 ? '' : 's'}`;
    $('users-table-body').innerHTML = list.map(u => `<tr><td><div class="admin-product-cell"><span class="admin-stat-icon wine"><i class="fa-solid fa-user"></i></span><span><strong>${esc(u.name || 'Cliente')}</strong><small>${esc(u.email)}</small><small>${esc([u.documentType, u.document].filter(Boolean).join(' · ') || 'Documento no registrado')}</small><small>${esc([u.address, u.neighborhood, u.locality].filter(Boolean).join(' · ') || 'Dirección no registrada')}</small></span></div></td><td>${esc(u.phone || '—')}</td><td>${esc(fmtDate(u.createdAt))}</td><td>${statusLabel(u.status !== 'inactive')}</td><td><button class="${u.status === 'inactive' ? 'admin-primary' : 'admin-secondary'}" style="min-height:32px;padding:8px 10px;font-size:9px" data-toggle-user="${esc(u.email)}"><i class="fa-solid ${u.status === 'inactive' ? 'fa-user-check' : 'fa-user-slash'}"></i> ${u.status === 'inactive' ? 'Activar' : 'Desactivar'}</button></td></tr>`).join('') || '<tr><td colspan="5"><div class="admin-empty">No se encontraron usuarios registrados.</div></td></tr>';
  }
  function toggleUser(email) {
    const list = window.ElevenData.getAccounts(); const user = list.find(u => String(u.email).toLowerCase() === String(email).toLowerCase()); if (!user) return;
    user.status = user.status === 'inactive' ? 'active' : 'inactive'; window.ElevenData.saveAccounts(list); renderUsers(); updateStats(); toast(`${user.name || user.email}: cuenta ${user.status === 'active' ? 'activada' : 'desactivada'}.`, 'info');
  }

  function renderSales() {
    const term = ($('sales-search')?.value || '').trim().toLowerCase(); const list = sales().filter(s => `${s.id} ${s.customerName} ${s.customerEmail} ${(s.items || []).map(i => i.name).join(' ')}`.toLowerCase().includes(term));
    $('sales-count').textContent = `${list.length} pedido${list.length === 1 ? '' : 's'}`;
    $('sales-table-body').innerHTML = list.map(s => `<tr><td><strong>${esc(s.id)}</strong><br><span class="status-pill active">Demo</span></td><td>${esc(s.customerName)}<br><small>${esc(s.customerEmail)}</small></td><td>${(s.items || []).reduce((n, item) => n + Number(item.quantity || 0), 0)} unidad(es)<br><small>${(s.items || []).map(item => `${esc(item.name)} × ${Number(item.quantity)}`).join('<br>')}</small></td><td>${esc(fmtDate(s.date))}</td><td><strong>${money(s.total)}</strong></td><td><button class="admin-icon-button" data-sale-detail="${esc(s.id)}" title="Ver detalle"><i class="fa-solid fa-eye"></i></button></td></tr>`).join('') || '<tr><td colspan="6"><div class="admin-empty">Todavía no hay pedidos registrados. Los pedidos de prueba creados desde el carrito aparecerán aquí.</div></td></tr>';
  }
  function exportCSV(filename, rows) {
    const csv = rows.map(row => row.map(value => `"${String(value ?? '').replace(/"/g, '""')}"`).join(',')).join('\r\n');
    const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' }); const url = URL.createObjectURL(blob); const link = document.createElement('a'); link.href = url; link.download = filename; document.body.appendChild(link); link.click(); link.remove(); setTimeout(() => URL.revokeObjectURL(url), 1200); toast('Archivo CSV generado correctamente.');
  }
  function salesRows(list) {
    const rows = [['Pedido', 'Fecha', 'Cliente', 'Correo', 'Teléfono', 'Dirección', 'Barrio', 'Localidad', 'Método de pago', 'Productos', 'Unidades', 'Total COP', 'Estado']];
    list.forEach(s => rows.push([s.id, s.date, s.customerName, s.customerEmail, s.phone || '', s.deliveryAddress || '', s.neighborhood || '', s.locality || '', s.paymentMethod || '', (s.items || []).map(i => `${i.name} x${i.quantity}`).join(' | '), (s.items || []).reduce((sum, i) => sum + Number(i.quantity || 0), 0), s.total, s.status || 'Pedido registrado (demo)']));
    return rows;
  }

  function filteredSales() {
    const from = $('report-from').value; const to = $('report-to').value;
    return sales().filter(s => { const day = String(s.date || '').slice(0, 10); return (!from || day >= from) && (!to || day <= to); });
  }
  function renderReport() {
    const list = filteredSales(); activeReportSales = list;
    const total = list.reduce((sum, sale) => sum + Number(sale.total || 0), 0); const units = list.reduce((sum, sale) => sum + (sale.items || []).reduce((sub, item) => sub + Number(item.quantity || 0), 0), 0);
    $('report-orders').textContent = String(list.length); $('report-total').textContent = money(total); $('report-units').textContent = String(units);
    $('report-table-body').innerHTML = list.map(s => `<tr><td>${esc(s.id)}</td><td>${esc(fmtDate(s.date))}</td><td><strong>${money(s.total)}</strong></td></tr>`).join('') || '<tr><td colspan="3"><div class="admin-empty">No hay pedidos para el periodo seleccionado.</div></td></tr>';
    const tally = {}; list.forEach(s => (s.items || []).forEach(item => { tally[item.name] = (tally[item.name] || 0) + Number(item.quantity || 0); }));
    const popular = Object.entries(tally).sort((a, b) => b[1] - a[1]).slice(0, 8); const max = Math.max(1, ...popular.map(item => item[1]));
    $('report-popular').innerHTML = popular.map(([name, count]) => `<div class="report-bar-line"><span class="report-bar-name" title="${esc(name)}">${esc(name)}</span><div class="report-bar-track"><div class="report-bar-fill" style="width:${Math.max(4, count / max * 100)}%"></div></div><strong class="report-bar-count">${count}</strong></div>`).join('') || '<div class="admin-empty">Los productos más solicitados aparecerán cuando haya pedidos.</div>';
  }
  function renderLowStock() {
    const low = products().filter(p => p.active !== false && Number(p.stock) <= 5).sort((a, b) => Number(a.stock) - Number(b.stock));
    $('low-stock-list').innerHTML = low.map(p => `<div class="low-stock-row"><div class="low-stock-product">${imageHTML(p.image, p.name)}<span><strong>${esc(p.name)}</strong><small>${esc(p.category)}</small></span></div><span class="stock-badge">${Number(p.stock)} unidades</span></div>`).join('') || '<div class="admin-empty"><i class="fa-solid fa-circle-check"></i><br>Todo bien: no hay productos activos con cinco unidades o menos.</div>';
  }
  function updateStats() {
    const ps = products(); const us = users(); const ss = sales();
    $('stat-products').textContent = String(ps.filter(p => p.active !== false).length);
    $('stat-users').textContent = String(us.filter(u => u.status !== 'inactive').length);
    $('stat-sales').textContent = String(ss.length);
    $('stat-revenue').textContent = money(ss.reduce((total, sale) => total + Number(sale.total || 0), 0));
  }
  function renderDashboardSales() {
    const list = sales().slice(0, 5);
    $('dashboard-sales-body').innerHTML = list.map(s => `<tr><td><strong>${esc(s.id)}</strong></td><td>${esc(s.customerName)}</td><td>${esc(fmtDate(s.date))}</td><td><strong>${money(s.total)}</strong></td><td><span class="status-pill active">Demo</span></td></tr>`).join('') || '<tr><td colspan="5"><div class="admin-empty">No hay pedidos todavía.</div></td></tr>';
  }
  function renderAll() { renderProducts(); renderRecipes(); renderUsers(); renderSales(); renderReport(); renderLowStock(); updateStats(); renderDashboardSales(); }
  function init() {
    if (!guard()) return;
    $('admin-today').textContent = new Date().toLocaleDateString('es-CO', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    document.querySelectorAll('.admin-nav').forEach(button => button.addEventListener('click', () => showPanel(button.dataset.panel)));
    document.querySelectorAll('[data-go-panel]').forEach(button => button.addEventListener('click', () => { showPanel(button.dataset.goPanel); if (button.dataset.goPanel === 'products' && button.textContent.toLowerCase().includes('agregar')) openProductForm(); if (button.dataset.goPanel === 'recipes' && button.textContent.toLowerCase().includes('editar')) openRecipeForm(); }));
    document.querySelectorAll('[data-cancel-form]').forEach(button => button.addEventListener('click', () => hideForm(button.dataset.cancelForm)));
    $('new-product').addEventListener('click', () => openProductForm()); $('product-form').addEventListener('submit', saveProduct); $('products-table-body').addEventListener('click', productAction); $('product-search').addEventListener('input', renderProducts);
    $('new-recipe').addEventListener('click', () => openRecipeForm()); $('recipe-form').addEventListener('submit', saveRecipe); $('recipes-admin-grid').addEventListener('click', recipeAction);
    $('user-search').addEventListener('input', renderUsers); $('users-table-body').addEventListener('click', event => { const button = event.target.closest('[data-toggle-user]'); if (button) toggleUser(button.dataset.toggleUser); });
    $('sales-search').addEventListener('input', renderSales); $('sales-table-body').addEventListener('click', event => { const button = event.target.closest('[data-sale-detail]'); if (!button) return; const sale = sales().find(s => s.id === button.dataset.saleDetail); if (!sale) return; alert(`Pedido: ${sale.id}\nCliente: ${sale.customerName}\nCorreo: ${sale.customerEmail}\nTeléfono: ${sale.phone || '—'}\nDirección: ${sale.deliveryAddress || '—'}\nBarrio: ${sale.neighborhood || '—'}\nLocalidad: ${sale.locality || '—'}\nPago elegido: ${sale.paymentMethod || '—'}\nFecha: ${fmtDate(sale.date)}\n\n${sale.items.map(item => `${item.name} x${item.quantity} — ${money(item.price * item.quantity)}`).join('\n')}\n\nTotal: ${money(sale.total)}\n\nEste registro es de demostración; no hubo cobro real.`); });
    $('export-sales').addEventListener('click', () => exportCSV('eleven-historial-ventas.csv', salesRows(sales())));
    $('apply-report').addEventListener('click', renderReport); $('clear-report').addEventListener('click', () => { $('report-from').value = ''; $('report-to').value = ''; renderReport(); });
    $('export-report').addEventListener('click', () => exportCSV('eleven-reporte-ventas.csv', salesRows(activeReportSales)));
    $('admin-logout').addEventListener('click', () => { localStorage.removeItem(SESSION_KEY); sessionStorage.setItem('elevenFlashV1', 'Has cerrado la sesión de administración.'); window.location.href = 'login.html'; });
    renderAll();
    const flash = sessionStorage.getItem('elevenFlashV1');
    if (flash) { sessionStorage.removeItem('elevenFlashV1'); toast(flash, 'info'); }
  }
  document.addEventListener('DOMContentLoaded', init);
})();
