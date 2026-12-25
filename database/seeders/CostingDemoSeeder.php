<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

// SAMPLE numbers only, to try the dashboard:  php artisan db:seed --class=CostingDemoSeeder
// Replace them with your real fabrics, prices and expenses from the dashboard.
class CostingDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Material::exists()) {
            return;
        }

        $m = collect([
            ['كريب سعودي', 'fabric', 'متر', 120, 95, 20],
            ['فسكوز', 'fabric', 'متر', 80, 70, 20],
            ['قطن مطبوع', 'fabric', 'متر', 12, 85, 15],
            ['دانتيل', 'accessory', 'متر', 40, 18, 10],
            ['سوستة', 'accessory', 'قطعة', 100, 3, 20],
            ['كيس تغليف', 'packaging', 'قطعة', 200, 6, 30],
        ])->mapWithKeys(fn ($r) => [$r[0] => Material::create(['name' => $r[0], 'type' => $r[1], 'unit' => $r[2], 'stock' => $r[3], 'cost' => $r[4], 'min_stock' => $r[5]])]);

        $recipes = [
            ['fabric' => ['كريب سعودي', 3.5], 'extra' => [['دانتيل', 0.5], ['سوستة', 1], ['كيس تغليف', 1]]],
            ['fabric' => ['فسكوز', 3.2], 'extra' => [['سوستة', 1], ['كيس تغليف', 1]]],
            ['fabric' => ['قطن مطبوع', 3.0], 'extra' => [['دانتيل', 0.8], ['كيس تغليف', 1]]],
        ];

        foreach (Product::orderBy('id')->take(6)->get() as $i => $p) {
            $r = $recipes[$i % 3];
            $p->materials()->sync(collect([$r['fabric'], ...$r['extra']])->mapWithKeys(fn ($x) => [$m[$x[0]]->id => ['qty' => $x[1]]])->all());
            $p->update(['labor_cost' => 80, 'stock' => 10 + $i, 'price' => $p->price > 0 ? max($p->price, 650) : 650]);
        }

        foreach ([['إعلانات فيسبوك', 'ads', 1500], ['شحن وتوصيل', 'shipping', 900], ['إيجار الورشة', 'rent', 2500]] as $k => [$t, $c, $a]) {
            Expense::create(['title' => $t, 'category' => $c, 'amount' => $a, 'spent_on' => today()->subDays($k * 4)]);
        }

        // Orders spread over the last months; most are confirmed so cost and profit are frozen.
        foreach (Product::orderBy('id')->take(6)->get() as $i => $p) {
            foreach ([0, 20, 45, 75] as $j => $daysAgo) {
                $qty = 1 + ($i + $j) % 3;
                $o = Order::create(['product_id' => $p->id, 'product_name' => $p->name_ar, 'price' => $p->price * $qty, 'quantity' => $qty, 'status' => 'new']);
                $o->forceFill(['created_at' => today()->subDays($daysAgo + $i)->setTime(14, 0)])->save();
                if (($i + $j) % 5 !== 4) {
                    $o->changeStatus('confirmed');
                }
            }
        }
    }
}
