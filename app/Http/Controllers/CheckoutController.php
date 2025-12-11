<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;


class CheckoutController extends Controller
{
public function process(Request $request)
{
$user = $request->user();
$cart = session('cart', []);


if (empty($cart)) {
return redirect()->route('cart.index')->with('error', 'Cart empty');
}


$order = Order::create([
'user_id' => $user->id,
'status' => 'pending',
'total' => 0,
'shipping_address' => [
'name' => $user->name,
'phone' => $user->phone,
]
]);


$total = 0;
foreach ($cart as $id => $item) {
$product = Product::find($id);
if (!$product) continue;


$subtotal = $product->price * $item['quantity'];


$order->items()->create([
'product_id' => $product->id,
'product_name' => $product->name,
'price' => $product->price,
'quantity' => $item['quantity'],
'subtotal' => $subtotal,
]);


$product->decrement('stock', $item['quantity']);
$total += $subtotal;
}


$order->update([
'total' => $total,
'status' => 'paid' // payment simulation
]);


session()->forget('cart');


return redirect()->route('user.purchases')->with('success', 'Order placed successfully');
}
}
