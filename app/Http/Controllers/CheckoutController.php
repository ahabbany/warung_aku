<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function process(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong.');
        }

        $customerName = auth()->check() ? auth()->user()->name : ($request->customer_name ?? 'Pelanggan');
        $customerPhone = auth()->user()->phone ?? '';

        $totalItems = 0;
        $totalPrice = 0;

        $message = "Halo Warung Aku, saya ingin memesan:\n\n";

        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
            $totalPrice += $subtotal;
            $message .= "* " . $item['name'] . " x" . $item['quantity'] . " = Rp" . number_format($subtotal, 0, ',', '.') . "\n";
        }

        $message .= "\nTotal Item: " . $totalItems;
        $message .= "\nTotal Harga: Rp" . number_format($totalPrice, 0, ',', '.');
        $message .= "\n\nTerima kasih.";

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'total_price' => $totalPrice,
            'total_items' => $totalItems,
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        session()->forget('cart');

        $encodedMessage = urlencode($message);
        $waNumber = '621235331414';
        $waUrl = "https://wa.me/{$waNumber}?text={$encodedMessage}";

        return redirect()->away($waUrl);
    }
}
