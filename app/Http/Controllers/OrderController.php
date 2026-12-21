<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Record the order request, then open WhatsApp.
    public function store(Request $request, Product $product)
    {
        $qty = max(1, min(10, $request->integer('qty', 1)));

        if (! preg_match('/bot|crawl|spider|facebookexternalhit|whatsapp\//i', (string) $request->userAgent())) {
            Order::create(['product_id' => $product->id, 'product_name' => $product->name_ar, 'price' => $product->price * $qty, 'quantity' => $qty]);
        }

        return redirect()->away($product->whatsappUrl().rawurlencode(' × '.$qty));
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->validate(['status' => 'required|in:new,processing,shipped,delivered,cancelled']));

        return back()->with('ok', 'تم تحديث الأوردر');
    }
}
