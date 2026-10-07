<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class HelperTest extends TestCase {

    /**
     * UT-01: sanitize_input trim + escape HTML
     */
    public function testUt01SanitizeInputTrimAndEscapeHtml(): void {
        // Arrange
        $input = '  <b>Hi</b>  ';

        // Act
        $actual = sanitize_input($input);

        // Assert
        $this->assertEquals('&lt;b&gt;Hi&lt;/b&gt;', $actual);
    }

    /**
     * UT-02: sanitize_input hapus backslash
     */
    public function testUt02SanitizeInputRemoveBackslash(): void {
        // Arrange
        $input = 'a\\b';

        // Act
        $actual = sanitize_input($input);

        // Assert
        $this->assertEquals('ab', $actual);
    }

    /**
     * UT-03: generate_slug dasar
     */
    public function testUt03GenerateSlugBasic(): void {
        // Arrange
        $input = 'Warga RW 7 Kompak';

        // Act
        $actual = generate_slug($input);

        // Assert
        $this->assertEquals('warga-rw-7-kompak', $actual);
    }

    /**
     * UT-04: generate_slug karakter khusus berurutan
     * Penyesuaian SQA: UT-04 sekarang mengharapkan 'hello-world' (bukan 'hello-world-')
     * karena perbaikan TK-11 memangkas tanda '-' di tepi dan merapikan slug.
     */
    public function testUt04GenerateSlugConsecutiveSpecialCharacters(): void {
        // Arrange
        $input = 'Hello,  World!!';

        // Act
        $actual = generate_slug($input);

        // Assert: Sesuai TK-11 tanda hubung di tepi dipangkas
        $this->assertEquals('hello-world', $actual);
    }

    /**
     * UT-05: generate_slug memangkas spasi tepi
     */
    public function testUt05GenerateSlugTrimEdges(): void {
        // Arrange
        $input = '  Judul Satu  ';

        // Act
        $actual = generate_slug($input);

        // Assert
        $this->assertEquals('judul-satu', $actual);
    }

    /**
     * UT-06: get_excerpt teks lebih pendek dari batas
     */
    public function testUt06GetExcerptShorterThanLimit(): void {
        // Arrange
        $text = 'Halo warga';
        $limit = 100;

        // Act
        $actual = get_excerpt($text, $limit);

        // Assert
        $this->assertEquals('Halo warga', $actual);
    }

    /**
     * UT-07: get_excerpt memotong di spasi terakhir
     */
    public function testUt07GetExcerptCutAtLastSpace(): void {
        // Arrange
        $text = 'one two three four';
        $limit = 10;

        // Act
        $actual = get_excerpt($text, $limit);

        // Assert
        $this->assertEquals('one two...', $actual);
    }

    /**
     * UT-08: get_excerpt tanpa spasi
     */
    public function testUt08GetExcerptWithoutSpace(): void {
        // Arrange
        $text = 'abcdefghijklmnop';
        $limit = 10;

        // Act
        $actual = get_excerpt($text, $limit);

        // Assert
        $this->assertEquals('abcdefghij...', $actual);
    }

    /**
     * UT-09: get_excerpt panjang tepat batas
     */
    public function testUt09GetExcerptExactLimit(): void {
        // Arrange
        $text = 'abcdefghij';
        $limit = 10;

        // Act
        $actual = get_excerpt($text, $limit);

        // Assert
        $this->assertEquals('abcdefghij', $actual);
    }

    /**
     * UT-10: format_date input kosong
     */
    public function testUt10FormatDateEmptyInput(): void {
        // Arrange
        $input = '';

        // Act
        $actual = format_date($input);

        // Assert
        $this->assertEquals('', $actual);
    }

    /**
     * UT-11: format_date tanggal valid
     * Penyesuaian SQA: UT-11 mengharapkan format Bahasa Indonesia '24 Agustus 2025'
     * karena implementasi TK-12 menggunakan DateTime + peta bulan Bahasa Indonesia independen dari locale.
     */
    public function testUt11FormatDateValidDate(): void {
        // Arrange
        $input = '2025-08-24';

        // Act
        $actual = format_date($input);

        // Assert: Format baku Bahasa Indonesia sesuai TK-12
        $this->assertEquals('24 Agustus 2025', $actual);
    }
}
