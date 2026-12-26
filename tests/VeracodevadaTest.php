<?php
/**
 * Tests for VeracodeVada
 */

use PHPUnit\Framework\TestCase;
use Veracodevada\Veracodevada;

class VeracodevadaTest extends TestCase {
    private Veracodevada $instance;

    protected function setUp(): void {
        $this->instance = new Veracodevada(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Veracodevada::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
