// Sidebar mobile toggle
document.addEventListener('DOMContentLoaded', function () {
  const sb = document.getElementById('sidebar');
  const bd = document.getElementById('sidebarBackdrop');
  const btn = document.getElementById('sidebarToggle');
  if (sb && btn) {
    const toggle = () => { sb.classList.toggle('show'); bd.classList.toggle('show'); };
    btn.addEventListener('click', toggle);
    bd.addEventListener('click', toggle);
  }
  // Konfirmasi aksi berbahaya: <form data-confirm="Pesan">
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.dataset.confirm)) e.preventDefault();
    });
  });
  // Auto-hide alert sukses
  document.querySelectorAll('.alert-auto').forEach(function (a) {
    setTimeout(function () { a.classList.remove('show'); setTimeout(() => a.remove(), 300); }, 5000);
  });
  // Pratinjau poster / foto
  document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      const img = document.querySelector(inp.dataset.preview);
      if (img && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.classList.remove('d-none'); }
    });
  });
});
