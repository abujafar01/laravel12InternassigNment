<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('checkout.index', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $cart = session()->get('cart', []);
        if(!$cart){
            return redirect()->route('cart.index');
        }

        $order = new Order();
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->total = collect($cart)->sum(function($item){
            return $item['price'] * $item['quantity'];
        });
        $order->save();

        foreach($cart as $product_id => $item){
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product_id,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('order.success', $order->id);
    }
}

