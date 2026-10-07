<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class PasswordResetTokenTest extends TestCase {

    public function testTokenValidWithin30Minutes(): void {
        $now = time();
        $record = [
            'id'         => 1,
            'admin_id'   => 1,
            'token_hash' => hash('sha256', 'sample_plain_token_12345'),
            'expires_at' => date('Y-m-d H:i:s', $now + 1800), // 30 menit ke depan
            'used_at'    => null,
        ];

        $result = validate_reset_token_record($record, $now);

        $this->assertTrue($result['valid']);
        $this->assertSame('valid', $result['reason']);
    }

    public function testTokenExpiredAfter30Minutes(): void {
        $now = time();
        $record = [
            'id'         => 2,
            'admin_id'   => 1,
            'token_hash' => hash('sha256', 'sample_expired_token'),
            'expires_at' => date('Y-m-d H:i:s', $now - 60), // kedaluwarsa 1 menit lalu
            'used_at'    => null,
        ];

        $result = validate_reset_token_record($record, $now);

        $this->assertFalse($result['valid']);
        $this->assertSame('expired', $result['reason']);
    }

    public function testTokenAlreadyUsed(): void {
        $now = time();
        $record = [
            'id'         => 3,
            'admin_id'   => 1,
            'token_hash' => hash('sha256', 'sample_used_token'),
            'expires_at' => date('Y-m-d H:i:s', $now + 1800),
            'used_at'    => date('Y-m-d H:i:s', $now - 300), // sudah dipakai 5 menit lalu
        ];

        $result = validate_reset_token_record($record, $now);

        $this->assertFalse($result['valid']);
        $this->assertSame('already_used', $result['reason']);
    }

    public function testTokenNotFound(): void {
        $result = validate_reset_token_record(null);

        $this->assertFalse($result['valid']);
        $this->assertSame('not_found', $result['reason']);
    }
}
