<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('frontend.cart', compact('cart'));
    }

    // public function add(Request $request)
    // {
    //     $request->validate(['product_id' => 'required|exists:products,id']);

    //     $product = Product::find($request->product_id);

    //     $cart = session('cart', []);
    //     if(isset($cart[$product->id])) {
    //         $cart[$product->id]['quantity']++;
    //     } else {
    //         $cart[$product->id] = [
    //             'id' => $product->id,
    //             'name' => $product->name,
    //             'price' => $product->price,
    //             'image' => $product->image,
    //             'quantity' => 1
    //         ];
    //     }

    //     session(['cart' => $cart]);
    //     return back()->with('success', 'Added to cart');
    // }


    public function add(Request $request)
        {
            $request->validate(['product_id' => 'required|exists:products,id']);

            $product = Product::find($request->product_id);
            $cart = session('cart', []);

            if(isset($cart[$product->id])) {
                $cart[$product->id]['quantity']++;
            } else {
                $cart[$product->id] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image,
                    'quantity' => 1
                ];
            }

            session(['cart' => $cart]);
            return back()->with('success', 'Added to cart');
            //return redirect()->route('cart.index')->with('success', 'Product Added to Cart');
        }


        public function update(Request $request)
        {
            $cart = session('cart', []);

            if(isset($cart[$request->id])) {
                $cart[$request->id]['quantity'] = $request->quantity;
                session(['cart' => $cart]);
            }
            return back()->with('success', 'Cart updated');
        }

        public function remove(Request $request)
        {
            $cart = session('cart', []);
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session(['cart' => $cart]);
            }
            return back()->with('success', 'Item removed');
        }

}




