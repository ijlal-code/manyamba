// Konfirmasi dengan SweetAlert2, pengganti confirm() bawaan browser.
(() => {
  window.askConfirm = async ({ title, message, label }) => {
    const result = await Swal.fire({
      title, text: message, icon: 'warning',
      showCancelButton: true, confirmButtonText: label, cancelButtonText: 'Batal',
      confirmButtonColor: '#b3261e', cancelButtonColor: '#5f6f66',
      reverseButtons: true, focusCancel: true,
      // Harus di dalam dialog editor yang terbuka agar tidak tertutup olehnya.
      target: document.querySelector('dialog[open]') || document.body,
    });
    return result.isConfirmed;
  };

  document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.dataset.confirm) return;
    event.preventDefault();
    const ok = await window.askConfirm({ title: form.dataset.confirmTitle, message: form.dataset.confirm, label: form.dataset.confirmLabel || 'Ya, hapus' });
    if (ok) form.submit();
  });
})();
