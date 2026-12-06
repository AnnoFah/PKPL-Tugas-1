/// <reference types="cypress" />
// =====================================================================
// TC-FAS-001 - Kelola Fasilitas: tambah, ubah, hapus (Admin)
// Traceability : RQ-009 -> FS-006 -> TCond-016, TCond-017 -> CI-038..041
// Prioritas    : Medium
// Tujuan       : Admin dapat menambah, mengubah, dan menghapus fasilitas;
//                nama kosong ditolak oleh validasi server.
// Data uji     : nama unik per run (timestamp) supaya tidak bentrok dan
//                semua data uji dihapus kembali (kondisi awal terjaga).
// =====================================================================

const unik = (p) => `${p} ${Date.now()}`;

// Helper: tambah fasilitas lewat UI
const tambahFasilitas = (nama, kategori = 'Ibadah', status = 'aktif') => {
  cy.visitAdmin('fasilitas_form.php');
  cy.get('#nama').type(nama);
  cy.get('#kategori').type(kategori);
  cy.get('#deskripsi').type('Data uji otomatis Cypress');
  cy.get('#status').select(status);
  cy.contains('button', 'Tambah Fasilitas').click();
  cy.location('pathname').should('match', /\/admin\/fasilitas\.php$/);
};

// Helper: hapus fasilitas berdasarkan nama (confirm() otomatis diterima Cypress)
const hapusFasilitas = (nama) => {
  cy.visitAdmin('fasilitas.php');
  cy.contains('tr', nama).within(() => {
    cy.contains('button', 'Hapus').click();
  });
};

describe('TC-FAS-001 - Kelola Fasilitas', () => {
  beforeEach(() => {
    cy.sessionAdmin();
  });

  it('1. Admin menambah fasilitas valid dan data muncul di daftar', () => {
    const nama = unik('Fasilitas Uji Tambah');
    tambahFasilitas(nama);
    cy.contains('tr', nama).should('contain.text', 'Ibadah').and('contain.text', 'Aktif');
    cy.screenshot('TC-FAS-001_1_tambah');
    hapusFasilitas(nama); // cleanup
  });

  it('2. Admin mengubah nama dan status fasilitas', () => {
    const nama = unik('Fasilitas Uji Ubah');
    const namaBaru = `${nama} (Revisi)`;
    tambahFasilitas(nama);
    cy.contains('tr', nama).within(() => cy.contains('a', 'Edit').click());
    cy.get('#nama').clear().type(namaBaru);
    cy.get('#status').select('perbaikan');
    cy.contains('button', 'Simpan Perubahan').click();
    cy.location('pathname').should('match', /\/admin\/fasilitas\.php$/);
    cy.contains('tr', namaBaru).should('contain.text', 'Perbaikan');
    cy.screenshot('TC-FAS-001_2_ubah');
    hapusFasilitas(namaBaru); // cleanup
  });

  it('3. Admin menghapus fasilitas dan data hilang dari daftar', () => {
    const nama = unik('Fasilitas Uji Hapus');
    tambahFasilitas(nama);
    hapusFasilitas(nama);
    cy.location('pathname').should('match', /\/admin\/fasilitas\.php$/);
    cy.contains(nama).should('not.exist');
    cy.screenshot('TC-FAS-001_3_hapus');
  });

  it('4. Nama fasilitas kosong ditolak oleh validasi server', () => {
    cy.visitAdmin('fasilitas_form.php');
    // Lepas atribut required agar validasi SERVER (bukan browser) yang diuji
    cy.get('#nama').invoke('removeAttr', 'required');
    cy.get('#kategori').type('Ibadah');
    cy.contains('button', 'Tambah Fasilitas').click();
    cy.get('.alert.error').should('contain.text', 'wajib diisi');
    cy.location('pathname').should('match', /\/admin\/fasilitas_form\.php$/);
    cy.screenshot('TC-FAS-001_4_nama-kosong');
  });
});
