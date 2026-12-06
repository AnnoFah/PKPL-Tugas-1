// =====================================================================
// Custom commands bersama (dipakai semua spec)
// =====================================================================

// Basis URL aplikasi tanpa garis miring di akhir (mendukung Apache subfolder maupun php -S)
const root = () => Cypress.config('baseUrl').replace(/\/+$/, '');

// Buka halaman di dalam folder /admin/
Cypress.Commands.add('visitAdmin', (page = 'index.php') => {
  cy.visit(`${root()}/admin/${page}`);
});

// Login lewat UI (dipakai langsung pada test yang memang menguji login)
Cypress.Commands.add('loginAdmin', (user = Cypress.env('ADMIN_USER'), pass = Cypress.env('ADMIN_PASS')) => {
  cy.visitAdmin('index.php');
  cy.get('#username').clear().type(user);
  cy.get('#password').clear().type(pass, { log: false });
  cy.contains('button', 'Login ke Dashboard').click();
});

// Login yang di-cache (dipakai test fitur lain agar tidak login berulang kali)
Cypress.Commands.add('sessionAdmin', () => {
  cy.session(
    'admin-rw7',
    () => {
      cy.loginAdmin();
      cy.location('pathname').should('match', /\/admin\/dashboard\.php$/);
    },
    {
      validate() {
        cy.request({ url: `${root()}/admin/dashboard.php`, followRedirect: false })
          .its('status').should('eq', 200);
      },
    }
  );
});
