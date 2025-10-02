/* =================================================================
  ADMIN PANEL JAVASCRIPT - WEBSITE RW 7 TEMAS (VERSI GABUNGAN)
================================================================= */

document.addEventListener('DOMContentLoaded', function() {

    // --- 1. Logika untuk Hamburger Menu Admin ---
    const hamburger = document.querySelector('.hamburger-menu');
    const sidebar = document.querySelector('.sidebar');
    
    if (hamburger && sidebar) {
        hamburger.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // --- 2. Logika untuk Submenu Collapsible ---
    const submenuItems = document.querySelectorAll('.sidebar-menu li.has-submenu > a');
    
    submenuItems.forEach(item => {
        item.addEventListener('click', function(event) {
            // Mencegah link berpindah halaman
            event.preventDefault(); 
            
            // Mengambil elemen <li> yang merupakan induk dari link <a> ini
            const parentLi = this.parentElement;
            
            // Memberikan atau menghapus kelas 'active' pada <li>
            parentLi.classList.toggle('active');
        });
    });

    // --- 3. Logika untuk menampilkan nama file yang di-upload ---
    const allFileInputs = document.querySelectorAll('.file-input');
    
    allFileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const fileNameSpan = this.nextElementSibling.querySelector('.file-name');
            
            if (this.files.length > 0) {
                fileNameSpan.textContent = this.files[0].name;
            } else {
                fileNameSpan.textContent = 'Belum ada file yang dipilih';
            }
        });
    });

});