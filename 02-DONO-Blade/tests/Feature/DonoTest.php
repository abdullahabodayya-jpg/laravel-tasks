<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class DonoTest extends TestCase {
    public function test_frontend_pages(): void {
        foreach (['/','/products.html','/cart.html','/login.html','/admin/index.html'] as $url) $this->get($url)->assertOk();
    }
}
