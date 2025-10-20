// Mengambil elemen pagination
const pagination = document.querySelector('.pagination');

// Mengambil semua link pagination
const pageLinks = pagination.querySelectorAll('a');

// Menambahkan event listener ke setiap link pagination
pageLinks.forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();

    // Menghapus kelas 'active' dari semua link pagination
    pageLinks.forEach(link => {
      link.classList.remove('active');
    });

    // Menambahkan kelas 'active' ke link yang diklik
    this.classList.add('active');

    // Lakukan proses lain yang diperlukan saat link pagination diklik
    // Misalnya, memuat data halaman baru melalui AJAX
    // dan memperbarui konten halaman dengan hasilnya
  });
});