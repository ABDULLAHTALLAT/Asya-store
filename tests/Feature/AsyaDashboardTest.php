<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsyaDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_and_saves(): void
    {
        $this->withSession(['asya_admin' => true]);
        $p = ['name' => 'اسدال', 'sku' => 'A1', 'category' => 'إسدالات قطن', 'color' => '#000000', 'price' => 100, 'stock' => 3];
        $this->postJson('/admin/asya/products', $p)->assertOk();
        $this->postJson('/admin/asya/products', ['name' => '<img>'] + $p)->assertStatus(422);
        $this->get('/admin')->assertOk()->assertSee('const ASYA', false)->assertDontSee('@verbatim', false);
    }
}
