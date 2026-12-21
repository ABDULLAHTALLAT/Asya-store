<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Show the login form.
    public function loginForm()
    {
        return view('admin.login');
    }

    // Check the password against the stored hash.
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

    public function index()
    {
        $days = collect(range(6, 0))->mapWithKeys(fn ($i) => [today()->subDays($i)->format('m/d') => Order::whereDate('created_at', today()->subDays($i))->count()]);

        return view('admin.dashboard', [
            'stats' => [
                'كل الأوردرات' => Order::count(),
                'أوردرات النهارده' => Order::whereDate('created_at', today())->count(),
                'مبيعات مؤكدة (ج.م)' => number_format(Order::where('status', 'confirmed')->sum('price')),
                'المنتجات' => Product::count(),
            ],
            'days' => $days,
            'sales' => collect(range(29, 0))->map(fn ($i) => (float) Order::where('status', 'confirmed')->whereDate('created_at', today()->subDays($i))->sum('price')),
            'more' => [
                'أوردرات الشهر' => Order::where('created_at', '>=', today()->startOfMonth())->count(),
                'أوردرات مؤكدة' => Order::where('status', 'confirmed')->count(),
                'أوردرات ملغية' => Order::where('status', 'cancelled')->count(),
                'تقييمات مستنية' => \App\Models\Review::where('approved', false)->count(),
            ],
            // مبيعات آخر ١٢ شهر
            'months' => collect(range(11, 0))->mapWithKeys(function ($i) {
                $m = today()->startOfMonth()->subMonths($i);

                return [$m->format('Y/m') => (float) Order::where('status', 'confirmed')->whereBetween('created_at', [$m, $m->copy()->endOfMonth()])->sum('price')];
            }),
            // متوسط قيمة الأوردر المؤكد
            'average' => round((float) Order::where('status', 'confirmed')->avg('price')),
            // تقييمات محتاجة مراجعة
            'pending' => Review::where('approved', false)->latest()->limit(10)->get(),
            // كل المنتجات مع متوسط تقييمها
            'catalog' => Product::withCount('reviews')->withAvg('reviews', 'stars')->latest()->get(),
            'latest' => Order::latest()->limit(20)->get(),
            'low' => Product::whereNotNull('stock')->where('stock', '<=', 3)->get(),
            'top' => Order::selectRaw('product_name, count(*) as total')->groupBy('product_name')->orderByDesc('total')->limit(5)->pluck('total', 'product_name'),
            'statuses' => collect(Order::STATUSES)->mapWithKeys(fn ($label, $key) => [$label => Order::where('status', $key)->count()]),
        ]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['id', 'product', 'quantity', 'total', 'status', 'date']);
            foreach (Order::orderBy('id')->cursor() as $o) {
                fputcsv($out, [$o->id, ltrim($o->product_name, '=+-@'), $o->quantity, $o->price, $o->status, $o->created_at]);
            }
            fclose($out);
        }, 'asya-orders.csv');
    }

    public function products()
    {
        return view('admin.products', ['products' => Product::with('images', 'reviews')->latest()->get()]);
    }

    public function orders()
    {
        return view('admin.orders', ['orders' => Order::latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Product);

        return back()->with('ok', 'تمت إضافة المنتج');
    }

    public function update(Request $request, Product $product)
    {
        $this->save($request, $product);

        return back()->with('ok', 'تم حفظ التعديل');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('ok', 'تم حذف المنتج');
    }

    public function destroyImage(ProductImage $image)
    {
        $image->delete();

        return back()->with('ok', 'تم حذف الصورة');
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

    private function save(Request $request, Product $product): void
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
            'images' => 'nullable|array|max:6',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['images']);
        $product->fill($data + ['is_best_seller' => $request->boolean('is_best_seller')])->save();

        foreach ($request->file('images', []) as $file) {
            $path = $file->store('products', 'public');
            // The first upload replaces an empty or logo placeholder.
            if (! $product->image || $product->image === 'logo-beige.png') {
                $product->update(['image' => $path]);
            } else {
                $product->images()->create(['path' => $path]);
            }
        }
    }
}
