document.addEventListener('DOMContentLoaded', () => {
  let active = null;
  let opener = null;
  let closing = false;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');

  function openEditor(id, trigger = null) {
    const dialog = document.getElementById(id);
    if (!(dialog instanceof HTMLDialogElement) || active) return;
    opener = trigger;
    active = dialog;
    dialog.classList.remove('is-closing');
    dialog.showModal();
    document.body.classList.add('editor-open');
    const heading = document.getElementById(id + '-title');
    if (heading) heading.focus({ preventScroll: true });
    requestAnimationFrame(() => updateScrollHint(dialog));
  }

  function closeEditor() {
    if (!active || closing) return;
    const dialog = active;
    closing = true;
    dialog.classList.add('is-closing');
    window.setTimeout(() => {
      dialog.close();
      dialog.classList.remove('is-closing');
      document.body.classList.remove('editor-open');
      active = null;
      closing = false;
      if (opener && opener.isConnected) opener.focus({ preventScroll: true });
      opener = null;
    }, reduced.matches ? 0 : 180);
  }

  document.addEventListener('click', event => {
    const trigger = event.target.closest('[data-open-editor]');
    if (trigger) { openEditor(trigger.dataset.openEditor, trigger); return; }
    if (event.target.closest('[data-close-editor]')) { closeEditor(); return; }
    if (active && event.target === active) {
      const box = active.getBoundingClientRect();
      if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) closeEditor();
    }
  });
  function updateScrollHint(dialog) {
    const area = dialog.querySelector('.dialog-body');
    if (!area) return;
    dialog.classList.toggle('has-more', area.scrollTop + area.clientHeight < area.scrollHeight - 2);
  }

  window.addEventListener('resize', () => { if (active) updateScrollHint(active); });
  document.querySelectorAll('.editor-dialog').forEach(dialog => {
    const area = dialog.querySelector('.dialog-body');
    if (area) area.addEventListener('scroll', () => updateScrollHint(dialog), { passive: true });
    dialog.addEventListener('cancel', event => { event.preventDefault(); closeEditor(); });
  });

  // The service category can render either a public accordion or a budget-flow card.
  document.querySelectorAll('.editor-form').forEach(form => {
    const category = form.querySelector('select[name="category"]');
    const group = form.querySelector('[data-service-display]');
    if (!category || !group) return;
    const sync = () => { const visible = category.value === 'layanan'; group.hidden = !visible; group.querySelector('select').disabled = !visible; };
    category.addEventListener('change', sync); sync();
  });

  const keyForm = document.querySelector('[data-key-generator]');
  if (keyForm) {
    const button = keyForm.querySelector('[data-key-generate]');
    const result = keyForm.querySelector('[data-key-result]');
    const value = keyForm.querySelector('[data-key-value]');
    const expiry = keyForm.querySelector('[data-key-expiry]');
    const message = keyForm.querySelector('[data-key-message]');
    const status = document.getElementById('access-status');
    const disableForm = document.querySelector('[data-key-disable]');
    let deadline = 0, timer = null, hasActive = keyForm.dataset.hasActive === '1';
    const refresh = () => {
      if (!deadline) return;
      const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
      if (!remaining) {
        value.textContent = ''; result.hidden = true; deadline = 0;
        clearInterval(timer); hasActive = false; if (disableForm) disableForm.hidden = true; message.textContent = 'Kunci telah kedaluwarsa. Buat kunci baru jika diperlukan.';
        if (status) status.textContent = 'Tidak ada kunci aktif';
      } else expiry.textContent = `Sisa waktu: ${Math.floor(remaining / 60)} menit ${String(remaining % 60).padStart(2, '0')} detik.`;
    };
    document.addEventListener('visibilitychange', refresh);
    keyForm.addEventListener('submit', async event => {
      event.preventDefault();
      if (hasActive && !(await window.askConfirm({ title:'Buat kunci baru?', message:'Kunci bersama sebelumnya langsung tidak berlaku.', label:'Buat kunci' }))) return;
      button.disabled = true; message.textContent = 'Membuat kunci…';
      try {
        const response = await fetch(keyForm.action, { method:'POST', body:new FormData(keyForm), headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, cache:'no-store', credentials:'same-origin' });
        if (!response.ok) throw new Error('Permintaan gagal. Periksa sesi admin dan coba lagi.');
        const data = await response.json();
        value.textContent = data.key; result.hidden = false; hasActive = true; if (disableForm) disableForm.hidden = false;
        deadline = Date.now() + data.expires_in * 1000;
        if (status) status.textContent = 'Aktif hingga ' + new Date(data.expires_at).toLocaleString('id-ID');
        message.textContent = 'Kunci berhasil dibuat. Salin sebelum memuat ulang halaman.';
        clearInterval(timer); timer = setInterval(refresh, 1000); refresh();
      } catch (error) { message.textContent = 'Hasil tidak dapat dipastikan. Kunci sebelumnya mungkin sudah tidak berlaku; buat kunci baru bila perlu.'; }
      finally { button.disabled = false; }
    });
    keyForm.querySelector('[data-key-copy]').addEventListener('click', async () => {
      if (!value.textContent) return;
      try { await navigator.clipboard.writeText(value.textContent); message.textContent = 'Kunci disalin.'; }
      catch (_) { const range=document.createRange(); range.selectNodeContents(value); const selection=window.getSelection(); selection.removeAllRanges(); selection.addRange(range); message.textContent='Salin teks kunci yang dipilih secara manual.'; }
    });
  }

  const reopen = document.getElementById('reopen-editor');
  if (reopen) openEditor(reopen.dataset.editor);
});
