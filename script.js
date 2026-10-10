// ===== KERANJANG (simulasi sederhana, tanpa database) =====
let jumlahBarang = 0;

const labelKeranjang = document.getElementById("jumlahKeranjang");
const tombolTambah = document.querySelectorAll(".btn-tambah");
const elemenToast = document.getElementById("notifikasi");
const isiToast = document.getElementById("isiNotifikasi");
const toast = new bootstrap.Toast(elemenToast, { delay: 2500 });

// Menampilkan notifikasi singkat
function tampilkanNotifikasi(teks) {
  isiToast.textContent = teks;
  toast.show();
}

// Setiap tombol "Tambah ke Keranjang" menambah jumlah barang
tombolTambah.forEach(function (tombol) {
  tombol.addEventListener("click", function () {
    jumlahBarang++;
    labelKeranjang.textContent = jumlahBarang;
    tampilkanNotifikasi(tombol.dataset.nama + " berhasil ditambahkan ke keranjang.");
  });
});

// ===== FORM KONTAK + MODAL KONFIRMASI =====
// CATATAN: fitur ini hanya simulasi. Pesan TIDAK dikirim ke email atau server sungguhan.
const formKontak = document.getElementById("formKontak");
const modalKonfirmasi = new bootstrap.Modal(document.getElementById("modalKonfirmasi"));
const tombolYaKirim = document.getElementById("tombolYaKirim");

formKontak.addEventListener("submit", function (event) {
  event.preventDefault(); // cegah halaman reload

  // Validasi sederhana: kolom wajib terisi dan format email benar
  if (!formKontak.checkValidity()) {
    formKontak.reportValidity(); // tampilkan pesan validasi browser
    return;                      // modal tidak dibuka
  }
  modalKonfirmasi.show();
});

// Tombol "Ya, Kirim": tutup modal, tampilkan notifikasi, kosongkan form
tombolYaKirim.addEventListener("click", function () {
  modalKonfirmasi.hide();
  tampilkanNotifikasi("Pesan berhasil dikirim. Terima kasih!");
  formKontak.reset();
});

 // navbar active
const menuNavbar = document.querySelectorAll(".navbar-nav .nav-link.active-onclick");

// Setiap menu diklik, pindahkan warna aktif ke menu tersebut
menuNavbar.forEach(function (menu) {
  menu.addEventListener("click", function () {
    // Hapus warna aktif dari semua menu
    menuNavbar.forEach(function (item) {
      item.classList.remove("active");
    });

    // Berikan warna aktif pada menu yang diklik
    menu.classList.add("active");
  });
});

// Tombol "Batal" sudah menutup modal lewat atribut data-bs-dismiss di HTML.
