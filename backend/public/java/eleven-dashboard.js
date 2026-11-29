(() => {
  const tabs = [...document.querySelectorAll('[data-tab]')];
  const sections = [...document.querySelectorAll('[data-section]')];
  const names = new Set(sections.map(el => el.dataset.section));
  function activate(tab) {
    const current = names.has(tab) ? tab : 'resumen';
    tabs.forEach(btn => { const active = btn.dataset.tab === current; btn.classList.toggle('active', active); btn.setAttribute('aria-current', active ? 'page' : 'false'); });
    sections.forEach(el => el.classList.toggle('active', el.dataset.section === current));
    const url = new URL(window.location.href);
    url.searchParams.set('panel', current);
    history.replaceState(null, '', url.toString());
  }
  tabs.forEach(btn => btn.addEventListener('click', () => activate(btn.dataset.tab)));
  document.querySelectorAll('[data-go]').forEach(btn => btn.addEventListener('click', () => activate(btn.dataset.go)));
  activate(new URLSearchParams(location.search).get('panel') || 'resumen');
  document.querySelectorAll('[data-search]').forEach(input => input.addEventListener('input', () => {
    const term = input.value.trim().toLocaleLowerCase('es');
    const tbody = document.getElementById(input.dataset.search);
    if (!tbody) return;
    tbody.querySelectorAll('tbody tr').forEach(row => { row.hidden = !row.textContent.toLocaleLowerCase('es').includes(term); });
  }));
})();
