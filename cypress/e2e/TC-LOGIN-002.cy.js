/// <reference types="cypress" />
// =====================================================================
// TC-LOGIN-002 - Login dengan kredensial tidak valid (Negative path)
// Traceability : RQ-002 -> FS-001 -> TCond-002 -> CI-004, CI-005
// Prioritas    : High
// Tujuan       : Kredensial salah ditolak dengan pesan GENERIK yang sama;
//                halaman admin tanpa sesi dialihkan ke login.
// Catatan      : Aplikasi membatasi 5 kegagalan / 15 menit per username+IP
//                (RQ-003). Spec ini sengaja hanya 1 kegagalan per username
//                supaya akun 'admin' tidak terkunci untuk spec lain.
// =====================================================================

const PESAN_GAGAL = 'Username atau password yang Anda masukkan salah.';

describe('TC-LOGIN-002 - Login kredensial tidak valid', () => {
  it('1. Password salah ditolak dengan pesan generik', () => {
    cy.visitAdmin('index.php');
    cy.get('#username').type(Cypress.env('ADMIN_USER'));
    cy.get('#password').type('password_salah_123', { log: false });
    cy.contains('button', 'Login ke Dashboard').click();
    cy.get('.alert.error').should('be.visible').and('contain.text', PESAN_GAGAL);
    cy.location('pathname').should('not.match', /dashboard\.php$/);
    cy.screenshot('TC-LOGIN-002_1_password-salah');
  });

  it('2. Username tidak terdaftar ditolak dengan pesan yang sama', () => {
    cy.visitAdmin('index.php');
    cy.get('#username').type('user_tidak_ada_xyz');
    cy.get('#password').type('admin123', { log: false });
    cy.contains('button', 'Login ke Dashboard').click();
    cy.get('.alert.error').should('contain.text', PESAN_GAGAL);
    cy.screenshot('TC-LOGIN-002_2_username-tidak-terdaftar');
  });

  it('3. Input injeksi SQL ditolak dan tidak melewati autentikasi', () => {
    cy.visitAdmin('index.php');
    cy.get('#username').type("' OR '1'='1' -- ");
    cy.get('#password').type("' OR '1'='1", { log: false });
    cy.contains('button', 'Login ke Dashboard').click();
    cy.get('.alert.error').should('contain.text', PESAN_GAGAL);
    cy.location('pathname').should('not.match', /dashboard\.php$/);
    cy.screenshot('TC-LOGIN-002_3_injeksi-sql');
  });

  it('4. Isian kosong tidak dapat dikirim (validasi form)', () => {
    cy.visitAdmin('index.php');
    cy.contains('button', 'Login ke Dashboard').click();
    cy.get('#username:invalid').should('exist');
    cy.location('pathname').should('not.match', /dashboard\.php$/);
  });

  it('5. Akses halaman admin tanpa login dialihkan ke halaman login', () => {
    ['dashboard.php', 'berita.php', 'fasilitas.php', 'pengaturan.php'].forEach((hal) => {
      cy.visitAdmin(hal);
      cy.location('pathname').should('not.contain', hal);
      cy.contains('button', 'Login ke Dashboard').should('be.visible');
    });
    cy.screenshot('TC-LOGIN-002_5_redirect-tanpa-sesi');
  });
});
