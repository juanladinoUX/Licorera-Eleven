document.addEventListener('DOMContentLoaded', () => {
    const grid = document.querySelector('.recetas-grid');
    const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
    const labelFor = category => category === 'Tropicales' ? 'Tropical' : category === 'Refrescantes' ? 'Refrescante' : 'Clásico';
    if (grid && window.ElevenData) {
        const recipes = window.ElevenData.getRecipes();
        grid.innerHTML = recipes.filter(recipe => recipe.active !== false).map(recipe => `
          <article class="receta-card visible" data-categoria="${esc(recipe.category)}" data-nombre="${esc(recipe.name)}">
            <div class="receta-imagen"><span class="receta-badge">${esc(labelFor(recipe.category))}</span><img loading="lazy" src="${esc(recipe.image || 'imgs/coctel 4.jpg')}" onerror="this.src='imgs/coctel 4.jpg'" alt="${esc(recipe.name)}"></div>
            <div class="receta-body"><h2 class="receta-title">${esc(recipe.name)}</h2><p class="receta-description">${esc(recipe.description || '')}</p>
              <div class="receta-columns"><div class="receta-seccion"><h4>Ingredientes</h4><ul>${(recipe.ingredients || []).map(item => `<li>${esc(item)}</li>`).join('')}</ul></div>
              <div class="receta-seccion"><h4>Preparación</h4><p class="receta-preparacion">${esc(recipe.preparation || '')}</p></div></div>
              <div class="receta-footer"><span>Vaso: ${esc(recipe.glass || 'A elección')}</span><span>${esc(recipe.time || '5 min')}</span></div>
            </div>
          </article>`).join('') || '<p class="catalog-empty-state">No hay recetas activas en este momento.</p>';
    }
    const filtros = document.querySelectorAll('.receta-filtro');
    const buscador = document.getElementById('buscarReceta');
    const aplicarFiltros = () => {
        const categoriaActiva = document.querySelector('.receta-filtro.active')?.dataset.categoria || 'Todos';
        const termino = (buscador?.value || '').trim().toLowerCase();
        document.querySelectorAll('.receta-card').forEach(card => {
            const categoria = card.dataset.categoria;
            const nombre = (card.dataset.nombre || '').toLowerCase();
            const ingredients = card.querySelector('.receta-seccion ul')?.textContent?.toLowerCase() || '';
            const coincideCategoria = categoriaActiva === 'Todos' || categoria === categoriaActiva;
            const coincideBusqueda = !termino || nombre.includes(termino) || ingredients.includes(termino);
            const mostrar = coincideCategoria && coincideBusqueda;
            card.style.display = mostrar ? '' : 'none';
            if (mostrar) requestAnimationFrame(() => card.classList.add('visible'));
        });
    };
    filtros.forEach(filtro => filtro.addEventListener('click', () => {
        filtros.forEach(item => item.classList.remove('active'));
        filtro.classList.add('active'); aplicarFiltros();
    }));
    buscador?.addEventListener('input', aplicarFiltros);
    if ('IntersectionObserver' in window) {
        const observador = new IntersectionObserver(entradas => entradas.forEach(entrada => {
            if (entrada.isIntersecting) { entrada.target.classList.add('visible'); observador.unobserve(entrada.target); }
        }), { threshold: 0.12 });
        document.querySelectorAll('.receta-card').forEach(card => observador.observe(card));
    }
    aplicarFiltros();
});
