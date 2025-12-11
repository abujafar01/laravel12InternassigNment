<?php

namespace App\Http\Controllers\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class SSLCommerzController extends Controller
{
public function pay(Request $r){
// prepare payload, call sslcommerz api, redirect to payment page
}


public function success(Request $r){
// validate, mark order paid
}
}
