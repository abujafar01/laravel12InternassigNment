<?php

namespace App\Http\Controllers\User;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Auth;


class ProfileController extends Controller
{
public function index(){
return view('user.profile.index');
}


public function orders(){
$orders = Order::where('email', Auth::user()->email)->latest()->paginate(10);
return view('user.profile.orders', compact('orders'));
}


public function orderShow($id){
$order = Order::with('items.product')->where('email', Auth::user()->email)->findOrFail($id);
return view('user.profile.order_show', compact('order'));
}
}
