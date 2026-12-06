/// <reference types="cypress" />
// =====================================================================
// TC-LOGIN-001 - Login valid dan Logout (Admin)
// Traceability : RQ-001 -> FS-001 -> TCond-001 -> CI-001, CI-002, CI-003
// Prioritas    : High
// Tujuan       : Admin masuk dengan kredensial valid, ID sesi dibuat ulang,
//                diarahkan ke dashboard; logout menghancurkan sesi.
// Data uji     : admin / admin123 (config/database.sql, lihat README)
// Prasyarat    : Apache/php -S hidup, database rw7_temas sudah diimpor
// =====================================================================

describe('TC-LOGIN-001 - Login valid dan Logout', () => {
  it('1. Halaman login tampil dengan form username dan password', () => {
    cy.visitAdmin('index.php');
    cy.get('#username').should('be.visible');
    cy.get('#password').should('be.visible');
    cy.contains('button', 'Login ke Dashboard').should('be.visible');
    cy.screenshot('TC-LOGIN-001_1_halaman-login');
  });

  it('2. Admin login dengan kredensial valid lalu diarahkan ke dashboard', () => {
    cy.loginAdmin();
    cy.location('pathname').should('match', /\/admin\/dashboard\.php$/);
    cy.get('h1').should('contain.text', 'Ringkasan Statistik Lingkungan');
    cy.get('h2').should('contain.text', 'Selamat Datang');
    cy.screenshot('TC-LOGIN-001_2_dashboard-setelah-login');
  });

  it('3. ID sesi dibuat ulang setelah login berhasil', () => {
    cy.visitAdmin('index.php');
    cy.getCookie('PHPSESSID').then((sebelum) => {
      expect(sebelum, 'cookie sesi sebelum login').to.exist;
      cy.get('#username').type(Cypress.env('ADMIN_USER'));
      cy.get('#password').type(Cypress.env('ADMIN_PASS'), { log: false });
      cy.contains('button', 'Login ke Dashboard').click();
      cy.location('pathname').should('match', /\/admin\/dashboard\.php$/);
      cy.getCookie('PHPSESSID').should((sesudah) => {
        expect(sesudah.value, 'ID sesi sesudah login').to.not.eq(sebelum.value);
      });
    });
  });

  it('4. Logout mengakhiri sesi dan admin kembali ke halaman login', () => {
    cy.loginAdmin();
    cy.location('pathname').should('match', /\/admin\/dashboard\.php$/);
    cy.get('a.logout-btn').click();
    cy.location('pathname').should('match', /\/admin\/(index\.php)?$/);
    cy.contains('button', 'Login ke Dashboard').should('be.visible');
    cy.screenshot('TC-LOGIN-001_4_setelah-logout');
  });

  it('5. Setelah logout, halaman dashboard tidak dapat diakses lagi', () => {
    cy.loginAdmin();
    cy.get('a.logout-btn').click();
    cy.visitAdmin('dashboard.php');
    cy.location('pathname').should('not.match', /dashboard\.php$/);
    cy.contains('button', 'Login ke Dashboard').should('be.visible');
  });
});
