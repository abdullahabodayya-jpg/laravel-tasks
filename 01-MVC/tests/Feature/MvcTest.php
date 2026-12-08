<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class MvcTest extends TestCase {
    public function test_three_data_types(): void {
        $this->get('/')->assertOk()->assertViewHasAll(['title','topics','student'])->assertSee('Demo student')->assertSee('Controller');
    }
}
