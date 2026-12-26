<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

// Materials (fabrics + accessories), buying stock, and turning materials into finished isdals.
class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $materials = Material::withCount('products')
            ->when(array_key_exists((string) $type, Material::TYPES), fn ($q) => $q->where('type', $type))
            ->orderByRaw('(stock <= min_stock) desc')->orderBy('name')->get();

        return view('admin.materials', [
            'materials' => $materials,
            'type' => $type,
            'allValue' => round(Material::get()->sum(fn ($m) => $m->value()), 2),
            'movements' => StockMovement::with('material', 'product')->latest('id')->limit(12)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $initial = (float) ($data['stock'] ?? 0);
        $material = Material::create($data);

        if ($initial > 0) {
            StockMovement::create(['material_id' => $material->id, 'kind' => 'adjust', 'qty' => $initial, 'amount' => round($initial * $material->cost, 2), 'note' => 'رصيد افتتاحي']);
        }

        return back()->with('ok', 'تمت إضافة الخامة');
    }

    public function update(Request $request, Material $material)
    {
        $before = $material->stock;
        $material->update($this->data($request));

        if (abs($material->stock - $before) > 0.0001) {
            StockMovement::create(['material_id' => $material->id, 'kind' => 'adjust', 'qty' => $material->stock - $before, 'note' => 'تعديل يدوي للرصيد']);
        }

        return back()->with('ok', 'تم حفظ الخامة');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return back()->with('ok', 'تم حذف الخامة');
    }

    // "I bought 30 metres for 4500": raises stock and updates the average cost.
    public function purchase(Request $request, Material $material)
    {
        $data = $request->validate(['qty' => 'required|numeric|gt:0|max:1000000', 'total' => 'required|numeric|min:0|max:100000000', 'note' => 'nullable|string|max:190']);
        DB::transaction(fn () => $material->purchase((float) $data['qty'], (float) $data['total'], $data['note'] ?? null));

        return back()->with('ok', 'تم تسجيل الشراء وتحديث التكلفة');
    }

    // Production screen: what can I make now + the planner.
    public function production(Request $request)
    {
        $products = Product::with('materials')->orderBy('name_ar')->get();
        $plan = null;

        if ($request->filled('plan_product')) {
            $product = $products->firstWhere('id', (int) $request->query('plan_product'));
            $qty = max(1, min(100000, (int) $request->query('plan_qty', 10)));

            if ($product && $product->materials->isNotEmpty()) {
                $lines = $product->materials->map(function ($m) use ($qty) {
                    $need = round($m->pivot->qty * $qty, 3);
                    $missing = max(0, round($need - $m->stock, 3));

                    return ['material' => $m, 'need' => $need, 'have' => $m->stock, 'missing' => $missing, 'buy_cost' => round($missing * $m->cost, 2)];
                });
                $plan = [
                    'product' => $product, 'qty' => $qty, 'lines' => $lines,
                    'cost' => round($product->unitCost() * $qty, 2), 'revenue' => round($product->price * $qty, 2),
                    'profit' => round($product->profit() * $qty, 2), 'buy_total' => round($lines->sum('buy_cost'), 2),
                    'ok' => $lines->every(fn ($l) => $l['missing'] <= 0),
                ];
            }
        }

        return view('admin.production', ['products' => $products, 'plan' => $plan, 'runs' => StockMovement::with('product')->where('kind', 'production')->whereNotNull('product_id')->latest('id')->limit(10)->get()->unique(fn ($r) => $r->product_id.$r->created_at)]);
    }

    // Make N pieces: uses up the materials and adds the pieces to the product stock.
    public function produce(Request $request)
    {
        $data = $request->validate(['product_id' => ['required', Rule::exists('products', 'id')], 'qty' => 'required|integer|min:1|max:100000']);
        $product = Product::with('materials')->findOrFail($data['product_id']);

        if ($product->materials->isEmpty()) {
            return back()->withErrors(['qty' => 'ضيف الخامات المستخدمة في المنتج الأول (وصفة المنتج).']);
        }

        $short = $product->materials->filter(fn ($m) => $m->stock + 0.0001 < $m->pivot->qty * $data['qty']);
        if ($short->isNotEmpty()) {
            return back()->withErrors(['qty' => 'الخامات مش كفاية: '.$short->map(fn ($m) => $m->name.' ناقص '.round($m->pivot->qty * $data['qty'] - $m->stock, 2).' '.$m->unit)->implode('، ')]);
        }

        DB::transaction(function () use ($product, $data) {
            foreach ($product->materials as $m) {
                $used = round($m->pivot->qty * $data['qty'], 3);
                $m->update(['stock' => round($m->stock - $used, 3)]);
                StockMovement::create(['material_id' => $m->id, 'product_id' => $product->id, 'kind' => 'production', 'qty' => -$used, 'amount' => round($used * $m->cost, 2), 'note' => 'إنتاج '.$data['qty'].' × '.$product->name_ar]);
            }
            $product->update(['stock' => ($product->stock ?? 0) + $data['qty']]);
        });

        return back()->with('ok', 'تم إنتاج '.$data['qty'].' قطعة وخصم الخامات من المخزون');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'type' => ['required', Rule::in(array_keys(Material::TYPES))],
            'unit' => 'required|string|max:20',
            'stock' => 'nullable|numeric|min:0|max:100000000',
            'cost' => 'required|numeric|min:0|max:100000000',
            'min_stock' => 'nullable|numeric|min:0|max:100000000',
            'supplier' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:1000',
        ]);
        // Empty number boxes arrive as null: treat them as zero.
        $data['stock'] = $data['stock'] ?? 0;
        $data['min_stock'] = $data['min_stock'] ?? 0;

        return $data;
    }
}
