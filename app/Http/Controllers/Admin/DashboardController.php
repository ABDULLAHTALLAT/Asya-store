<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Services\Finance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Show the login form.
    public function loginForm()
    {
        return view('admin.login');
    }

    // Check the username and password.
    public function login(Request $request)
    {
        $credentials = $request->validate(['username' => 'required|string', 'password' => 'required|string']);

        if (! Auth::validate($credentials)) {
            return back()->withErrors(['password' => 'اسم المستخدم أو كلمة المرور غير صحيحة']);
        }

        $request->session()->regenerate(); // prevents session fixation
        $request->session()->put('asya_admin', true);

        return redirect()->route('admin.dashboard');
    }

    // Log out and destroy the session.
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/ar');
    }

    // Overview: money, stock and orders on one screen.
    public function index()
    {
        $now = Finance::period(today()->startOfMonth(), today());
        $before = Finance::period(today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth());
        $products = Product::with('materials')->get();
        $materials = Material::orderBy('name')->get();

        return view('admin.dashboard', [
            'now' => $now,
            'before' => $before,
            'months' => Finance::months(12),
            'days' => collect(range(6, 0))->mapWithKeys(fn ($i) => [today()->subDays($i)->format('m/d') => Order::whereDate('created_at', today()->subDays($i))->count()]),
            'counts' => [
                'new' => Order::where('status', 'new')->count(),
                'today' => Order::whereDate('created_at', today())->count(),
                'products' => $products->count(),
                'reviews' => Review::where('approved', false)->count(),
            ],
            'inventoryValue' => round($materials->sum(fn ($m) => $m->value()), 2),
            'lowMaterials' => $materials->filter->isLow()->values(),
            'lowProducts' => $products->filter(fn ($p) => $p->stock !== null && $p->stock <= 3)->values(),
            // products sold at a loss or with a thin margin (needs a recipe or labour cost to judge)
            'weak' => $products->filter(fn ($p) => $p->unitCost() > 0 && ($p->margin() ?? 100) < 20)->sortBy(fn ($p) => $p->margin())->take(6)->values(),
            'noRecipe' => $products->filter(fn ($p) => $p->materials->isEmpty())->count(),
            'top' => Order::where('status', 'confirmed')->selectRaw('product_name, sum(quantity) as pieces, sum(price) as revenue')->groupBy('product_name')->orderByDesc('revenue')->limit(5)->get(),
            'latest' => Order::latest()->limit(8)->get(),
            'pending' => Review::where('approved', false)->latest()->limit(5)->get(),
        ]);
    }

    // Orders as a spreadsheet (opens in Excel), with cost and profit.
    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['id', 'product', 'quantity', 'total', 'cost', 'profit', 'status', 'date']);
            foreach (Order::orderBy('id')->cursor() as $o) {
                fputcsv($out, [$o->id, ltrim($o->product_name, '=+-@'), $o->quantity, $o->price, $o->cost, $o->profit(), $o->status, $o->created_at]);
            }
            fclose($out);
        }, 'asya-orders.csv');
    }

    // Products table (WordPress-style list).
    public function products(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $products = Product::with('materials')->withCount('reviews')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $w->where('name_ar', 'like', $like)->orWhere('name_en', 'like', $like);
            }))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.products', compact('products', 'q'));
    }

    // Add-product screen.
    public function create()
    {
        return view('admin.product_edit', ['p' => new Product, 'materials' => Material::orderBy('type')->orderBy('name')->get()]);
    }

    // Edit-product screen: details, photos, recipe and live cost preview.
    public function edit(Product $product)
    {
        $product->load('materials', 'images', 'reviews');

        return view('admin.product_edit', ['p' => $product, 'materials' => Material::orderBy('type')->orderBy('name')->get()]);
    }

    public function orders(Request $request)
    {
        $status = $request->query('status');
        $orders = Order::with('product')->when(array_key_exists((string) $status, Order::STATUSES), fn ($q) => $q->where('status', $status))->latest()->paginate(30)->withQueryString();

        return view('admin.orders', ['orders' => $orders, 'status' => $status, 'counts' => Order::select('status', DB::raw('count(*) as n'))->groupBy('status')->pluck('n', 'status')]);
    }

    public function reviews()
    {
        return view('admin.reviews', ['reviews' => Review::with('product')->orderBy('approved')->latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $product = $this->save($request, new Product);

        return redirect()->route('admin.products.edit', $product)->with('ok', 'تمت إضافة المنتج');
    }

    public function update(Request $request, Product $product)
    {
        $this->save($request, $product);

        return back()->with('ok', 'تم حفظ التعديل');
    }

    public function destroy(Product $product)
    {
        Product::deleteUpload($product->image);
        $product->images->each(fn ($i) => Product::deleteUpload($i->path));
        $product->delete();

        return redirect()->route('admin.products')->with('ok', 'تم حذف المنتج');
    }

    public function destroyImage(ProductImage $image)
    {
        Product::deleteUpload($image->path);
        $image->delete();

        return back()->with('ok', 'تم حذف الصورة');
    }

    // Swap: the chosen extra photo becomes the main one and the old main goes to the extras.
    public function makeMain(ProductImage $image)
    {
        $product = $image->product;
        $old = $product->image;
        $product->update(['image' => $image->path]);

        if ($old && $old !== 'logo-beige.png') {
            $image->update(['path' => $old]);
        } else {
            $image->delete();
        }

        return back()->with('ok', 'تم تغيير الصورة الرئيسية');
    }

    public function approveReview(Review $review)
    {
        $review->update(['approved' => true]);

        return back()->with('ok', 'تم نشر التقييم');
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('ok', 'تم حذف التقييم');
    }

    private function save(Request $request, Product $product): Product
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:120',
            'name_en' => 'nullable|string|max:120',
            'price' => 'required|numeric|min:0|max:1000000',
            'description_ar' => 'nullable|string|max:2000',
            'description_en' => 'nullable|string|max:2000',
            'fabric' => 'nullable|string|max:120',
            'sizes' => 'nullable|string|max:120',
            'colors' => 'nullable|string|max:120',
            'stock' => 'nullable|integer|min:0',
            'old_price' => 'nullable|numeric|gt:price|max:1000000',
            'labor_cost' => 'nullable|numeric|min:0|max:1000000',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'images' => 'nullable|array|max:6',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'recipe' => 'nullable|array|max:40',
            'recipe.*.material_id' => 'nullable|integer|exists:materials,id',
            'recipe.*.qty' => 'nullable|numeric|min:0|max:100000',
        ]);
        $recipe = $data['recipe'] ?? [];
        unset($data['images'], $data['recipe'], $data['main_image']);
        $data['labor_cost'] = $data['labor_cost'] ?? 0;
        $product->fill($data + ['is_best_seller' => $request->boolean('is_best_seller')])->save();

        // Recipe: one row per material; empty or zero rows are ignored.
        if ($request->has('recipe') || $request->has('recipe_present')) {
            $sync = [];
            foreach ($recipe as $row) {
                if (! empty($row['material_id']) && (float) ($row['qty'] ?? 0) > 0) {
                    $sync[(int) $row['material_id']] = ['qty' => (float) $row['qty']];
                }
            }
            $product->materials()->sync($sync);
        }

        // A new main photo replaces the old one (uploaded files are deleted, bundled site photos are kept).
        if ($request->hasFile('main_image')) {
            $old = $product->image;
            $product->update(['image' => Product::storeUpload($request->file('main_image'))]);
            Product::deleteUpload($old);
        }

        foreach ($request->file('images', []) as $file) {
            $path = Product::storeUpload($file);
            // The first upload replaces an empty or logo placeholder.
            if (! $product->image || $product->image === 'logo-beige.png') {
                $product->update(['image' => $path]);
            } else {
                $product->images()->create(['path' => $path]);
            }
        }

        return $product;
    }
}
