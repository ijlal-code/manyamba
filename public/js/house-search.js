// Saran langsung dan riwayat pencarian (disimpan di peramban ini saja).
(() => {
  const form = document.querySelector('[data-house-search]');
  const input = form.querySelector('input');
  const box = form.querySelector('[data-suggestions]');
  const KEY = 'riwayat-cari-rumah';
  let timer, request;
  const history = () => { try { const v = JSON.parse(localStorage.getItem(KEY)); return Array.isArray(v) ? v : []; } catch { return []; } };
  const store = list => { try { localStorage.setItem(KEY, JSON.stringify(list)); } catch {} };
  const remember = term => { term = term.trim(); if (term) store([term, ...history().filter(t => t !== term)].slice(0, 5)); };
  const el = (tag, text, cls) => Object.assign(document.createElement(tag), { textContent: text, className: cls || '' });
  const option = (text, value) => {
    const button = el('button', text, 'suggestion'); button.type = 'button';
    button.onclick = () => { input.value = value; form.requestSubmit(); };
    return button;
  };
  const show = nodes => { box.replaceChildren(...nodes); box.hidden = !nodes.length; };
  const historyNodes = () => {
    const list = history(); if (!list.length) return [];
    const clear = el('button', 'Hapus riwayat', 'suggestion-clear'); clear.type = 'button';
    clear.onclick = () => { store([]); input.focus(); update(); };
    return [el('p', 'Riwayat pencarian'), ...list.map(t => option(t, t)), clear];
  };
  const update = () => {
    clearTimeout(timer); request?.abort();
    const q = input.value.trim();
    if (!q) return show(historyNodes());
    timer = setTimeout(async () => {
      request = new AbortController();
      try {
        const response = await fetch(form.dataset.url + '?cari=' + encodeURIComponent(q), { headers: { Accept: 'application/json' }, signal: request.signal });
        if (!response.ok) throw new Error();
        const rows = await response.json();
        show(rows.length
          ? rows.map(r => option(`${r.house_number} — ${r.head_name}${r.position ? ' (' + r.position + ')' : ''}`, r.house_number))
          : [el('p', 'Belum ditemukan.'), ...historyNodes()]);
      } catch (error) { if (error.name !== 'AbortError') show([]); }
    }, 250);
  };
  input.addEventListener('input', update);
  input.addEventListener('focus', update);
  form.addEventListener('submit', () => remember(input.value));
  form.addEventListener('keydown', e => {
    if (e.key === 'Escape') return show([]);
    if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
    const items = [input, ...box.querySelectorAll('button')];
    const next = items[items.indexOf(document.activeElement) + (e.key === 'ArrowDown' ? 1 : -1)];
    if (next) { e.preventDefault(); next.focus(); }
  });
  form.addEventListener('focusout', e => { if (!form.contains(e.relatedTarget)) { clearTimeout(timer); request?.abort(); setTimeout(() => { if (!form.contains(document.activeElement)) box.hidden = true; }, 200); } });
  // Halaman hasil kosong: tampilkan riwayat juga.
  const empty = document.querySelector('[data-empty-history]');
  if (empty) empty.replaceChildren(...historyNodes().filter(n => n.className !== 'suggestion-clear'));
})();
