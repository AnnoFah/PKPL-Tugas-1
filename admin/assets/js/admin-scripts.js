/* =================================================================
  ADMIN PANEL JAVASCRIPT - WEBSITE RW 07 TEMAS
  Logika Navigasi, Submenu, dan Interaksi UI
================================================================= */

document.addEventListener('DOMContentLoaded', function() {

    // --- 1. Logika untuk Hamburger Menu & Mobile Drawer ---
    const hamburger = document.getElementById('hamburgerBtn') || document.querySelector('.hamburger-menu');
    const sidebar = document.getElementById('adminSidebar') || document.querySelector('.sidebar');
    const backdrop = document.getElementById('sidebarBackdrop') || document.querySelector('.sidebar-backdrop');
    
    function toggleSidebar() {
        if (sidebar) {
            sidebar.classList.toggle('active');
        }
        if (backdrop) {
            backdrop.classList.toggle('active');
        }
    }

    function closeSidebar() {
        if (sidebar) {
            sidebar.classList.remove('active');
        }
        if (backdrop) {
            backdrop.classList.remove('active');
        }
    }

    if (hamburger) {
        hamburger.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleSidebar();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function() {
            closeSidebar();
        });
    }

    // Tutup sidebar saat resize window ke desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            closeSidebar();
        }
    });

    // --- 2. Logika untuk Submenu Collapsible (Accordion) ---
    const submenuItems = document.querySelectorAll('.sidebar-menu li.has-submenu > a');
    
    submenuItems.forEach(item => {
        item.addEventListener('click', function(event) {
            event.preventDefault(); 
            const parentLi = this.parentElement;
            parentLi.classList.toggle('active');
        });
    });

    // --- 3. Logika untuk File Upload Name Display & Live Preview ---
    const allFileInputs = document.querySelectorAll('.file-input, input[type="file"]');
    
    allFileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const wrapper = this.closest('.file-upload-wrapper');
            const fileNameSpan = wrapper ? wrapper.querySelector('.file-name') : this.parentElement.querySelector('.file-name');
            
            if (fileNameSpan) {
                if (this.files && this.files.length > 0) {
                    fileNameSpan.textContent = '📄 ' + this.files[0].name;
                    fileNameSpan.style.color = '#059669';
                    fileNameSpan.style.fontWeight = '600';
                } else {
                    fileNameSpan.textContent = 'Belum ada file yang dipilih';
                    fileNameSpan.style.color = '';
                    fileNameSpan.style.fontWeight = '';
                }
            }

            // Pratinjau langsung gambar jika user memilih file gambar
            if (this.files && this.files[0] && this.files[0].type.startsWith('image/')) {
                const formGroup = this.closest('.form-group');
                if (formGroup) {
                    let previewContainer = formGroup.querySelector('.image-preview');
                    if (!previewContainer) {
                        previewContainer = document.createElement('div');
                        previewContainer.className = 'image-preview';
                        previewContainer.style.marginBottom = '12px';
                        previewContainer.style.display = 'inline-block';
                        previewContainer.innerHTML = '<p style="margin: 0 0 6px 0; font-weight: 600; color: #059669; font-size: 0.85rem;">Pratinjau Gambar Baru:</p><img class="live-preview" style="max-width: 220px; max-height: 160px; object-fit: contain; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; padding: 4px; display: block;">';
                        formGroup.insertBefore(previewContainer, wrapper || this);
                    }
                    const previewImg = previewContainer.querySelector('img');
                    if (previewImg) {
                        previewImg.src = URL.createObjectURL(this.files[0]);
                    }
                }
            }
        });
    });

});