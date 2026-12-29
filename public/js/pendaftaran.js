const $ = id => document.getElementById(id);
const toast = $('toast');
if (toast.dataset.show === '1') {
  toast.classList.replace('hidden', 'flex');
  setTimeout(() => toast.classList.replace('flex', 'hidden'), 3300);
}

const zone = $('pdf-dropzone'), input = $('apply-pdf');
if (zone) {
  const check = () => {
    const f = input.files[0];
    let msg = '';
    if (f && !f.name.toLowerCase().endsWith('.pdf')) msg = 'Format file wajib PDF (.pdf)!';
    else if (f && f.size > 2 * 1024 * 1024) msg = 'Ukuran file maksimal 2 MB!';
    if (msg) input.value = '';
    $('pdf-error').textContent = msg;
    $('pdf-error').classList.toggle('hidden', !msg);
    $('pdf-filename').textContent = input.files[0]?.name ?? 'Klik atau seret file PDF ke sini';
  };
  zone.addEventListener('click', e => { if (e.target !== input) input.click(); });
  zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dropzone-active'); });
  zone.addEventListener('dragleave', () => zone.classList.remove('dropzone-active'));
  zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('dropzone-active');
    input.files = e.dataTransfer.files;
    check();
  });
  input.addEventListener('change', check);
}

const modal = $('modal-revisi');
document.querySelectorAll('[data-revisi]').forEach(btn => btn.addEventListener('click', () => {
  $('form-revisi').action = btn.dataset.revisi;
  $('rev-note-display').textContent = btn.dataset.catatan || 'Unggah ulang dokumen sesuai catatan admin.';
  modal.classList.replace('hidden', 'flex');
}));
document.querySelector('[data-tutup]')?.addEventListener('click', () => modal.classList.replace('flex', 'hidden'));
