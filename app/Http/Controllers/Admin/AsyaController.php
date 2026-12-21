<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Customer, Order, Product};
use Illuminate\Http\Request;

class AsyaController extends Controller
{
    // Text is printed with innerHTML in the dashboard, so markup characters are refused.
    private const SAFE = 'not_regex:/[<>"`\\\\]/';

    public function index()
    {
        $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
        $orders = Order::latest()->get();
        $sold = $orders->where('status', '!=', 'cancelled');
        $sum = fn ($from, $to) => (float) $sold->filter(fn ($o) => $o->created_at->between($from, $to))->sum('price');
        $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));
        $start = today()->startOfMonth();
        $cats = Product::pluck('category', 'id');

        return view('admin.asya', ['data' => [
            'products' => Product::latest('id')->get()->map(fn ($p) => [
                'id' => $p->id, 'name' => $p->name_ar, 'sku' => $p->sku ?: 'ASY-'.(100 + $p->id),
                'category' => $p->category ?: 'إسدالات قطن', 'price' => (float) $p->price, 'stock' => $p->stock,
                'color' => $p->color ?: '#7A0C1E', 'desc' => $p->description_ar ?? '',
            ]),
            'users' => Customer::latest('id')->get()->map(fn ($c) => $c->only('id', 'name', 'email', 'phone', 'gov', 'role', 'status') + ['orders' => 0, 'spent' => 0]),
            'orders' => $orders->map(fn ($o) => [
                'key' => $o->id, 'id' => '#ASY-'.(1000 + $o->id), 'customer' => $o->customer ?: 'طلب واتساب', 'gov' => $o->gov ?: '—',
                'product' => $o->product_name, 'amount' => (float) $o->price, 'status' => Order::STATUSES[$o->status] ?? $o->status,
                'date' => $o->created_at->day.' '.$months[$o->created_at->month - 1].' '.$o->created_at->year,
            ]),
            'sales' => (float) $sold->sum('price'),
            'week' => ['labels' => $days->map(fn ($d) => $d->format('m/d')), 'data' => $days->map(fn ($d) => $sum($d, $d->copy()->endOfDay()))],
            'month' => ['labels' => ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4'],
                'data' => collect(range(0, 3))->map(fn ($w) => $sum($start->copy()->addDays($w * 7), $w === 3 ? $start->copy()->endOfMonth() : $start->copy()->addDays($w * 7 + 6)->endOfDay()))],
            'categories' => $sold->countBy(fn ($o) => $cats[$o->product_id] ?? 'إسدالات قطن'),
            'govs' => $orders->whereNotNull('gov')->countBy('gov')->sortDesc()->take(5),
        ]]);
    }

    public function product(Request $r, ?Product $product = null)
    {
        $d = $r->validate([
            'name' => ['required', 'string', 'max:120', self::SAFE], 'sku' => ['required', 'string', 'max:40', self::SAFE],
            'category' => ['required', 'string', 'max:60', self::SAFE], 'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'price' => 'required|numeric|min:0|max:1000000', 'stock' => 'nullable|integer|min:0', 'desc' => ['nullable', 'string', 'max:2000', self::SAFE],
        ]);
        $d['name_ar'] = $d['name'];
        $d['description_ar'] = $d['desc'] ?? null;
        unset($d['name'], $d['desc']);
        ($product ?? new Product)->forceFill($d)->save();

        return response()->json(['ok' => true]);
    }

    public function customer(Request $r, ?Customer $customer = null)
    {
        $text = fn ($max) => ['required', 'string', "max:$max", self::SAFE];
        $d = $r->validate(['name' => $text(120), 'email' => ['required', 'email', 'max:120', self::SAFE], 'phone' => $text(20),
            'gov' => $text(60), 'role' => $text(30), 'status' => $text(20)]);
        ($customer ?? new Customer)->fill($d)->save();

        return response()->json(['ok' => true]);
    }

    public function deleteCustomer(Customer $customer)
    {
        $customer->delete();

        return response()->json(['ok' => true]);
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();

        return response()->json(['ok' => true]);
    }

    public function status(Request $r, Order $order)
    {
        $r->validate(['status' => 'required|in:'.implode(',', Order::STATUSES)]);
        $order->update(['status' => array_search($r->status, Order::STATUSES)]);

        return response()->json(['ok' => true]);
    }
}
