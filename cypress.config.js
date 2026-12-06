// =====================================================================
// Konfigurasi Cypress - Website RW 07 Temas (Panel Admin)
// SUT      : Website Profil & Tata Kelola Komunitas RW 07 Temas
// Base URL : php -S localhost:8000   -> http://localhost:8000   (default)
//            Apache XAMPP/Laragon    -> http://localhost/website-desa-company-profile
// Ganti tanpa edit file:  npx cypress run --config baseUrl=http://localhost/website-desa-company-profile
// =====================================================================
const { defineConfig } = require('cypress');

module.exports = defineConfig({
  e2e: {
    baseUrl: 'http://localhost:8000',
    specPattern: 'cypress/e2e/**/*.cy.js',
    viewportWidth: 1440,        // ukuran tetap supaya layout sama di semua mesin
    viewportHeight: 900,
    video: true,                // video otomatis dari Cypress (bukti tambahan)
    screenshotOnRunFailure: true,
    defaultCommandTimeout: 6000,
    testIsolation: true,        // cookie/session dibersihkan antar test (prinsip Isolation)
    env: {
      // Data uji terkontrol (sesuai README project & Test Plan 4.4)
      ADMIN_USER: 'admin',
      ADMIN_PASS: 'admin123',
    },
  },
});
