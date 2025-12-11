<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use PDF; // barryvdh/laravel-dompdf

class OrderController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Order::class);
        $orders = Order::with('user')->orderBy('id','DESC')->paginate(20);
        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders
        ]);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items.product','user');
        return Inertia::render('Admin/Orders/Show', [
            'order' => $order
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('update', $order);
        $request->validate(['status' => 'required|in:pending,processing,completed,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success','Order status updated');
    }

    public function invoice(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items.product','user');

        $data = ['order' => $order];

        $pdf = PDF::loadView('invoices.invoice', $data);

        $filename = 'invoice-' . $order->id . '.pdf';

        return $pdf->download($filename);
    }
}
