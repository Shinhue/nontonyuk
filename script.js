const total = document.getElementById('total');
document.addEventListener('change', () => {
  if (!total) return;
  const n = document.querySelectorAll('.kursi input:checked').length;
  total.textContent = 'Rp ' + (n * total.dataset.harga).toLocaleString('id-ID');
});
document.addEventListener('submit', e => {
  if (e.target.classList.contains('hapus') && !confirm('Yakin hapus data ini beserta data terkait?')) e.preventDefault();
});
