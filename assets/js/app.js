// Menunggu dokumen HTML selesai dimuat sebelum menjalankan logika antarmuka.
document.addEventListener('DOMContentLoaded', () => {
  // Mengambil tombol yang dipakai untuk membuka dan menutup sidebar.
  const toggleButton = document.querySelector('[data-sidebar-toggle]');
  // Mengambil elemen sidebar utama aplikasi.
  const sidebar = document.getElementById('app-sidebar');

  // Jika tombol dan sidebar tersedia, aktifkan mekanisme toggle sidebar.
  if (toggleButton && sidebar) {
    toggleButton.addEventListener('click', () => {
      // Menambah atau menghapus class `is-open` untuk mengubah visibilitas sidebar.
      sidebar.classList.toggle('is-open');
    });
  }

  // Mengambil select jenis surat yang mengontrol detail form dinamis.
  const suratType = document.querySelector('[data-surat-type]');
  // Mengambil seluruh grup detail surat yang bisa ditampilkan bergantian.
  const detailGroups = document.querySelectorAll('[data-detail-group]');

  // Menyesuaikan grup detail yang terlihat berdasarkan jenis surat yang dipilih.
  const updateSuratDetailVisibility = () => {
    // Jika elemen jenis surat tidak ada, hentikan fungsi lebih awal.
    if (!suratType) return;

    detailGroups.forEach((group) => {
      // Hanya grup yang cocok dengan nilai select aktif yang dibuat terlihat.
      group.classList.toggle('is-visible', group.getAttribute('data-detail-group') === suratType.value);
    });
  };

  // Pasang listener perubahan jenis surat dan jalankan sinkronisasi awal saat halaman dibuka.
  if (suratType) {
    suratType.addEventListener('change', updateSuratDetailVisibility);
    updateSuratDetailVisibility();
  }
});
