<?php
/**
 * Tests for TokenLedgerKit
 */

use PHPUnit\Framework\TestCase;
use Tokenledgerkit\Tokenledgerkit;

class TokenledgerkitTest extends TestCase {
    private Tokenledgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Tokenledgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokenledgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
