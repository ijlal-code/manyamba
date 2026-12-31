// Dialog konfirmasi pengganti confirm() bawaan browser.
(() => {
  const dialog = document.createElement('dialog');
  dialog.className = 'confirm-dialog';
  dialog.setAttribute('aria-labelledby', 'confirm-title');
  dialog.setAttribute('aria-describedby', 'confirm-message');
  dialog.innerHTML = '<div class="confirm-icon" aria-hidden="true">!</div><h2 id="confirm-title"></h2><p id="confirm-message"></p><div class="confirm-actions"><button type="button" class="button button-light" data-no autofocus>Batal</button><button type="button" class="button confirm-yes" data-yes></button></div>';
  let done = null;
  const close = answer => { if (!done) return; const resolve = done; done = null; dialog.close(); resolve(answer); };
  dialog.addEventListener('cancel', event => { event.preventDefault(); close(false); });
  dialog.addEventListener('click', event => {
    if (event.target.closest('[data-yes]')) close(true);
    else if (event.target.closest('[data-no]')) close(false);
  });

  window.askConfirm = ({ title, message, label }) => new Promise(resolve => {
    if (done) return resolve(false);
    done = resolve;
    if (!dialog.isConnected) document.body.append(dialog);
    dialog.querySelector('h2').textContent = title;
    dialog.querySelector('p').textContent = message;
    dialog.querySelector('[data-yes]').textContent = label;
    dialog.showModal();
  });

  document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.dataset.confirm || form.dataset.confirmed) return;
    event.preventDefault();
    const ok = await window.askConfirm({ title: form.dataset.confirmTitle, message: form.dataset.confirm, label: form.dataset.confirmLabel || 'Hapus' });
    if (ok) { form.dataset.confirmed = '1'; form.submit(); }
  });
})();
