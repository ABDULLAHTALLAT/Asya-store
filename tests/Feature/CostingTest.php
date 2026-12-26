<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Services\Finance;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class CostingTest extends TestCase
{
    // Fresh in-memory database for every test (calls migrate directly, so no Mockery is needed).
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh', ['--force' => true]);
    }

    // 3.5 m of fabric at 100 + 1 zipper at 5 + labour 80 = 435 cost; sold at 650 = 215 profit.
    private function product(): Product
    {
        $fabric = Material::create(['name' => 'كريب', 'type' => 'fabric', 'unit' => 'متر', 'stock' => 35, 'cost' => 100]);
        $zip = Material::create(['name' => 'سوستة', 'type' => 'accessory', 'unit' => 'قطعة', 'stock' => 50, 'cost' => 5]);
        $p = Product::create(['name_ar' => 'إسدال', 'price' => 650, 'labor_cost' => 80, 'stock' => 5]);
        $p->materials()->sync([$fabric->id => ['qty' => 3.5], $zip->id => ['qty' => 1]]);

        return $p->fresh('materials');
    }

    public function test_unit_cost_profit_and_margin(): void
    {
        $p = $this->product();

        $this->assertSame(355.0, $p->materialsCost());
        $this->assertSame(435.0, $p->unitCost());
        $this->assertSame(215.0, $p->profit());
        $this->assertSame(33.1, $p->margin());
        $this->assertSame(49.4, $p->markup());
    }

    public function test_can_make_is_limited_by_the_scarcest_material(): void
    {
        $p = $this->product(); // fabric 35 / 3.5 = 10, zippers 50 / 1 = 50

        $this->assertSame(10, $p->canMake());
        $this->assertSame('كريب', $p->limitingMaterial()->name);
    }

    public function test_purchase_updates_stock_and_weighted_average_cost(): void
    {
        $m = Material::create(['name' => 'قماش', 'type' => 'fabric', 'unit' => 'متر', 'stock' => 10, 'cost' => 100]);
        $m->purchase(10, 1400); // 10 m at 100 + 10 m at 140 => 20 m at 120

        $this->assertEquals(20, $m->fresh()->stock);
        $this->assertEquals(120, $m->fresh()->cost);
    }

    public function test_confirming_freezes_cost_and_takes_stock_and_cancel_restores_it(): void
    {
        $p = $this->product();
        $o = Order::create(['product_id' => $p->id, 'product_name' => 'إسدال', 'price' => 1300, 'quantity' => 2]);

        $o->changeStatus('confirmed');
        $this->assertEquals(870, $o->fresh()->cost);
        $this->assertEquals(430, $o->fresh()->profit());
        $this->assertEquals(3, $p->fresh()->stock);

        $o->changeStatus('confirmed'); // confirming twice must not deduct twice
        $this->assertEquals(3, $p->fresh()->stock);

        $o->changeStatus('cancelled');
        $this->assertEquals(5, $p->fresh()->stock);
        $this->assertEquals(0, $o->fresh()->cost);
    }

    public function test_period_report_subtracts_cost_and_expenses(): void
    {
        $p = $this->product();
        Order::create(['product_id' => $p->id, 'product_name' => 'إسدال', 'price' => 650, 'quantity' => 1])->changeStatus('confirmed');
        Order::create(['product_id' => $p->id, 'product_name' => 'إسدال', 'price' => 650, 'quantity' => 1]); // still new: ignored
        Expense::create(['title' => 'إعلان', 'category' => 'ads', 'amount' => 100, 'spent_on' => today()]);

        $r = Finance::period(today()->startOfMonth(), today());

        $this->assertSame(650.0, $r['revenue']);
        $this->assertSame(435.0, $r['cogs']);
        $this->assertSame(215.0, $r['gross']);
        $this->assertSame(115.0, $r['net']);
        $this->assertSame(1, Finance::breakEven(100, 215.0));
    }

    public function test_production_uses_materials_and_adds_finished_pieces(): void
    {
        $p = $this->product();
        $this->withSession(['asya_admin' => true])->post('/admin/production', ['product_id' => $p->id, 'qty' => 4])->assertSessionHas('ok');

        $this->assertEquals(9, $p->fresh()->stock);
        $this->assertEquals(21, Material::where('name', 'كريب')->first()->stock);

        // 7 more would need 24.5 m but only 21 m are left: refused, nothing changes.
        $this->withSession(['asya_admin' => true])->post('/admin/production', ['product_id' => $p->id, 'qty' => 7])->assertSessionHasErrors('qty');
        $this->assertEquals(21, Material::where('name', 'كريب')->first()->stock);
    }

    public function test_admin_pages_need_login_and_render_when_logged_in(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->product();

        foreach (['/admin', '/admin/products', '/admin/products/new', '/admin/orders', '/admin/reviews', '/admin/materials', '/admin/production', '/admin/expenses', '/admin/report', '/admin/calculator'] as $url) {
            $this->withSession(['asya_admin' => true])->get($url)->assertOk();
        }
    }
}
