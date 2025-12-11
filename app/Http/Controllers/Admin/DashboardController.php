<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;


class DashboardController extends Controller
{
public function index()
{
$totalOrders = Order::count();
$totalSales = Order::sum('total');
$todaySales = Order::whereDate('created_at', Carbon::today())->sum('total');


// last 7 days sales for chart
$labels = [];
$data = [];
for ($i = 6; $i >= 0; $i--) {
$date = Carbon::today()->subDays($i);
$labels[] = $date->format('d M');
$data[] = Order::whereDate('created_at', $date)->sum('total');
}
return view('admin.dashboard.index', compact('totalOrders','totalSales','todaySales','labels','data'));
}
}
