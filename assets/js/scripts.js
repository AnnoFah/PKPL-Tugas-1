/*
=================================================================
  FILE JAVASCRIPT UTAMA - WEBSITE RW 7 TEMAS
=================================================================
  PERHATIAN: 
  File ini berisi logika yang membuat website menjadi interaktif.
  Mengubah kode di file ini secara sembarangan dapat menyebabkan
  fitur-fitur di website menjadi rusak atau tidak berfungsi.

  Harap hanya mengubah bagian yang ditandai dengan instruksi
  "BISA DIUBAH" atau "AMAN DIUBAH".
=================================================================
*/


// BAGIAN 1: FUNGSI UNTUK MENU NAVIGASI DI HP (MOBILE)
// Fungsi ini yang membuat ikon tiga garis (hamburger) bisa diklik untuk memunculkan dan menyembunyikan menu di layar HP.
// >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI <<
document.addEventListener('DOMContentLoaded', function() {
  // Mencari elemen ikon hamburger di HTML
  const hamburger = document.querySelector('.hamburger');
  // Mencari elemen menu navigasi di HTML
  const navMenu = document.querySelector('.nav-menu');
  
  // Menambahkan fungsi "klik" pada ikon hamburger
  hamburger.addEventListener('click', function() {
    // Saat diklik, ikon hamburger akan berubah menjadi tanda silang (X)
    hamburger.classList.toggle('active');
    // Saat diklik, menu navigasi akan muncul atau menghilang
    navMenu.classList.toggle('active');
  });
  
  // Fungsi tambahan: Menutup menu secara otomatis jika salah satu link menu diklik.
  document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
  }));
});

//------------------------------------------------------------------------------------

// BAGIAN 2: EFEK HEADER SAAT HALAMAN DI-SCROLL
// Fungsi ini membuat tampilan header (bagian atas website) berubah saat pengguna menggulir halaman ke bawah.
window.addEventListener('scroll', function() {
  // Mencari elemen header di HTML
  const header = document.querySelector('.header');
  
  // Mengecek apakah pengguna sudah menggulir lebih dari 100 pixel dari atas
  if (window.scrollY > 100) {
    // >> BISA DIUBAH: Ganti angka 100 jika ingin mengubah jarak scroll sebelum header berubah.
    // Semakin besar angkanya, semakin jauh scroll yang dibutuhkan.
    
    // Jika sudah di-scroll, ubah latar belakang header menjadi sedikit transparan
    header.style.background = 'rgba(30, 60, 114, 0.95)';
    // Dan tambahkan efek blur (kaca buram) pada header
    header.style.backdropFilter = 'blur(10px)'; // >> BISA DIUBAH: Ganti angka 10px untuk menambah/mengurangi tingkat keburaman.
    
  } else {
    // Jika halaman kembali ke paling atas, kembalikan tampilan header seperti semula
    header.style.background = 'linear-gradient(135deg, #1e3c72 0%, #2a5298 100%)';
    header.style.backdropFilter = 'none';
  }
});

//------------------------------------------------------------------------------------

// BAGIAN 3: EFEK SCROLL HALUS
// Fungsi ini membuat halaman menggulir dengan mulus saat link internal (misal: tombol "Selengkapnya" yang mengarah ke bawah) diklik.
// >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI <<
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

//------------------------------------------------------------------------------------

// BAGIAN 4: ANIMASI ELEMEN MUNCUL SAAT DI-SCROLL
// Fungsi ini menggunakan "Intersection Observer", bayangkan seperti mata yang mengawasi halaman.
// Saat sebuah elemen (seperti kartu berita) masuk ke dalam pandangan mata, elemen itu akan dimunculkan dengan animasi.
const observerOptions = {
  // Kapan animasi harus dimulai
  threshold: 0.1, // >> BISA DIUBAH: Angka 0.1 artinya animasi mulai saat 10% elemen terlihat. Ganti ke 0.5 jika ingin animasi mulai saat elemen sudah setengah terlihat.
  
  // Mengatur batas 'pandangan mata'
  rootMargin: '0px 0px -50px 0px' // >> BISA DIUBAH: Angka -50px artinya elemen harus masuk 50px ke dalam layar sebelum animasi dimulai.
};

// Logika 'mata' pengawas. >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI <<
const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Menerapkan 'mata' pengawas ke elemen-elemen yang diinginkan
document.addEventListener('DOMContentLoaded', function() {
  // Daftar elemen yang ingin diberi animasi. >> BISA DIUBAH: Tambah atau hapus nama elemen di sini jika perlu.
  const animatedElements = document.querySelectorAll('.card, .excellence-item, .umkm-card, .gallery-item, .timeline-item');
  
  animatedElements.forEach(el => {
    // Kondisi awal elemen sebelum animasi: dibuat transparan dan sedikit turun
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)'; // >> BISA DIUBAH: Ganti 30px untuk mengatur jarak pergerakan animasi 'naik'.
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease'; // >> BISA DIUBAH: Ganti 0.6s untuk mengatur kecepatan animasi. Semakin besar, semakin lambat.
    
    // Memerintahkan 'mata' untuk mengawasi elemen ini
    observer.observe(el);
  });
});

//------------------------------------------------------------------------------------

// BAGIAN 5: FUNGSI GALERI FOTO (LIGHTBOX)
// Fungsi ini yang membuat gambar di galeri bisa diklik dan tampil membesar di tengah layar.
// >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI KARENA CUKUP RUMIT <<
document.addEventListener('DOMContentLoaded', function() {
  const galleryItems = document.querySelectorAll('.gallery-item');
  
  galleryItems.forEach(item => {
    item.addEventListener('click', function() {
      const img = this.querySelector('img');
      const overlay = this.querySelector('.gallery-overlay p');
      
      // Membuat elemen lightbox (kotak pop-up) secara dinamis
      const lightbox = document.createElement('div');
      lightbox.className = 'lightbox';
      lightbox.innerHTML = `
        <div class="lightbox-content">
          <span class="lightbox-close">&times;</span>
          <img src="${img.src}" alt="${img.alt}">
          <div class="lightbox-caption">${overlay ? overlay.textContent : img.alt}</div>
        </div>
      `;
      
      document.body.appendChild(lightbox);
      lightbox.style.display = 'flex';
      
      // Fungsi untuk menutup lightbox
      const closeBtn = lightbox.querySelector('.lightbox-close');
      closeBtn.addEventListener('click', () => {
        document.body.removeChild(lightbox);
      });
      
      // Menutup lightbox jika mengklik area gelap di luarnya
      lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
          document.body.removeChild(lightbox);
        }
      });
    });
  });
});

// Menambahkan gaya (CSS) untuk tampilan lightbox ke dalam HTML.
// >> Di sini Anda bisa mengubah tampilan lightbox jika perlu.
const lightboxStyles = `
  .lightbox {
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.9); /* BISA DIUBAH: Angka 0.9 menentukan kegelapan latar. Ganti ke 0.8 untuk lebih transparan. */
    display: none; justify-content: center; align-items: center; z-index: 10000;
  }
  .lightbox-content {
    position: relative; max-width: 90%; max-height: 90%; text-align: center;
  }
  .lightbox-content img {
    max-width: 100%; max-height: 80vh; object-fit: contain; border-radius: 10px;
  }
  .lightbox-close {
    position: absolute; top: -40px; right: 0; color: white;
    font-size: 2rem; /* BISA DIUBAH: Ukuran tombol silang (X) */
    cursor: pointer; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
  }
  .lightbox-caption {
    color: white; margin-top: 1rem; font-size: 1.1rem; /* BISA DIUBAH: Ukuran teks keterangan gambar */
  }
`;
const styleSheet = document.createElement('style');
styleSheet.textContent = lightboxStyles;
document.head.appendChild(styleSheet);


//------------------------------------------------------------------------------------

// BAGIAN 6: ANIMASI HITUNGAN ANGKA STATISTIK
// Fungsi ini membuat angka pada bagian statistik (misal: jumlah warga) berjalan dari 0 hingga angka target.
function animateCounter(element, target) {
  let current = 0;
  const increment = target / 100;
  const timer = setInterval(() => {
    current += increment;
    if (current >= target) {
      current = target;
      clearInterval(timer);
    }
    element.textContent = Math.floor(current);
  }, 20); // >> BISA DIUBAH: Angka 20 adalah kecepatan hitungan. Semakin kecil, semakin cepat. Coba ganti ke 10 atau 30.
}

// Menggunakan 'mata' pengawas untuk memulai animasi hitungan saat bagian statistik terlihat di layar.
// >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI <<
const statsObserver = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const statNumbers = entry.target.querySelectorAll('.stat-number');
      statNumbers.forEach(stat => {
        const target = parseInt(stat.textContent);
        animateCounter(stat, target);
      });
      statsObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

document.addEventListener('DOMContentLoaded', function() {
  const statsSection = document.querySelector('.statistics');
  if (statsSection) {
    statsObserver.observe(statsSection);
  }
});


//------------------------------------------------------------------------------------

// BAGIAN 7: VALIDASI FORMULIR KONTAK
// Fungsi ini untuk memeriksa apakah kolom yang wajib diisi sudah diisi sebelum formulir dikirim.
document.addEventListener('DOMContentLoaded', function() {
  const forms = document.querySelectorAll('form');
  
  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      const inputs = form.querySelectorAll('input[required], textarea[required]');
      let isValid = true;
      
      inputs.forEach(input => {
        if (!input.value.trim()) {
          isValid = false;
          // Jika kosong, ubah warna garis batas menjadi merah
          input.style.borderColor = '#ff6b6b';
        } else {
          // Jika terisi, kembalikan warna garis batas ke normal
          input.style.borderColor = '#ddd';
        }
      });
      
      if (!isValid) {
        // Jika ada yang kosong, batalkan pengiriman formulir
        e.preventDefault();
        // Tampilkan pesan peringatan
        alert('Mohon lengkapi semua field yang wajib diisi'); // >> AMAN DIUBAH: Ganti teks di dalam tanda kutip ini untuk mengubah pesan peringatan.
      }
    });
  });
});


//------------------------------------------------------------------------------------

// BAGIAN 8: LAZY LOADING (MEMPERCEPAT WEBSITE)
// Fungsi ini membuat gambar hanya di-load saat akan muncul di layar. Ini membuat loading awal website lebih cepat.
// >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI <<
document.addEventListener('DOMContentLoaded', function() {
  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src || img.src;
          img.classList.remove('lazy');
          observer.unobserve(img);
        }
      });
    });
    
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    lazyImages.forEach(img => imageObserver.observe(img));
  }
});

//------------------------------------------------------------------------------------

// BAGIAN 9: FILTER KATEGORI UNTUK HALAMAN UMKM
// Fungsi ini mengatur tombol filter (Semua, Kuliner, Jasa, dll) di halaman UMKM.
// >> SEBAIKNYA JANGAN DIUBAH BAGIAN INI. Untuk mengubah kategori, lakukan di file HTML-nya, bukan di sini. <<
document.addEventListener('DOMContentLoaded', function() {
  const filterButtons = document.querySelectorAll('.filter-btn');
  const categorySection = document.querySelectorAll('.category-section');
  
  if (filterButtons.length > 0) {
    filterButtons.forEach(button => {
      button.addEventListener('click', function() {
        const category = this.getAttribute('data-category');
        
        // Mengatur tombol mana yang aktif
        filterButtons.forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
        
        // Menampilkan dan menyembunyikan produk sesuai kategori yang dipilih
        categorySection.forEach(section => {
          if (category === 'all') {
            section.classList.remove('hidden');
          } else {
            if (section.getAttribute('data-category') === category) {
              section.classList.remove('hidden');
            } else {
              section.classList.add('hidden');
            }
          }
        });
      });
    });
  }
});