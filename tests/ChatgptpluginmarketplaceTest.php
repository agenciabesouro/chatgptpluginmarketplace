<?php
/**
 * Tests for chatgptpluginmarketplace
 */

use PHPUnit\Framework\TestCase;
use Chatgptpluginmarketplace\Chatgptpluginmarketplace;

class ChatgptpluginmarketplaceTest extends TestCase {
    private Chatgptpluginmarketplace $instance;

    protected function setUp(): void {
        $this->instance = new Chatgptpluginmarketplace(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Chatgptpluginmarketplace::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
