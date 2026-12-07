// ===== JELBANK Laravel - interaktivitas dashboard, halaman setoran, dan halaman pencairan =====
// JavaScript murni, tanpa framework atau library luar.

document.addEventListener('DOMContentLoaded', () => {

  /* Toast / Snackbar - umpan balik singkat setelah sebuah aksi berhasil */
  const toastContainer = document.getElementById('toastContainer');

  function showToast(pesan, durasi = 3000) {
    if (!toastContainer) return;

    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = pesan;
    toastContainer.appendChild(toast);

    requestAnimationFrame(() => {
      toast.classList.add('show');
    });

    setTimeout(() => {
      toast.classList.remove('show');
      toast.addEventListener('transitionend', () => toast.remove());
    }, durasi);
  }

  /* Pesan sukses dari server (Laravel session flash) ditampilkan sebagai toast.
     Pesan error tetap berupa kotak peringatan supaya terbaca sampai selesai. */
  document.querySelectorAll('[data-flash="sukses"]').forEach((kotak) => {
    showToast(kotak.textContent.trim(), 4000);
    kotak.remove();
  });

  /* PopUp Box: confirm() sebelum data dihapus.
     Kalau dikonfirmasi, permintaan hapus dikirim ke server lewat form tersembunyi
     dengan method DELETE dan token CSRF. Kalau JavaScript mati, tautan Hapus
     tetap membuka halaman konfirmasi /pencairan/hapus/{id}. */
  document.querySelectorAll('.action-links .delete').forEach((link) => {
    link.addEventListener('click', (event) => {
      event.preventDefault();

      // Label: pakai data-label kalau ada (contoh: setoran JB-260926-0318).
      // Kalau tidak ada, ambil dari kolom pertama dan kedua, contoh: Bank BCA (**** **** 4417)
      const sel = link.closest('tr') ? link.closest('tr').querySelectorAll('td') : [];
      let label = 'data ini';
      if (link.dataset.label) {
        label = link.dataset.label;
      } else if (sel.length > 1) {
        label = sel[0].textContent.trim() + ' (' + sel[1].textContent.trim() + ')';
      }
      if (!confirm('Yakin ingin menghapus ' + label + '?')) return;

      const buatInput = (nama, nilai) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = nama;
        input.value = nilai;
        return input;
      };

      const meta = document.querySelector('meta[name="csrf-token"]');

      const form = document.createElement('form');
      form.method = 'post';
      form.action = link.dataset.proses;
      form.append(
        buatInput('_token', meta ? meta.content : ''),
        buatInput('_method', 'DELETE')
      );
      document.body.appendChild(form);
      form.submit();
    });
  });

  /* alert() berisi detail setoran saat tombol Detail diklik.
     Datanya dibaca dari atribut data-* pada tombol (diisi oleh Blade). */
  document.querySelectorAll('.btn-detail').forEach((tombol) => {
    tombol.addEventListener('click', () => {
      const d = tombol.dataset;
      alert(
        'Detail Setoran\n\n' +
        'No. transaksi: ' + d.no + '\n' +
        'Tanggal: ' + d.tanggal + '\n' +
        'Jenis: ' + d.jenis + '\n' +
        'Volume: ' + d.volume + '\n' +
        'Harga per liter: ' + d.harga + '\n' +
        'Saldo masuk: ' + d.saldo + '\n' +
        'Status: ' + d.status
      );
    });
  });

});
