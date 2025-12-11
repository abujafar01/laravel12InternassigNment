@extends('layouts.app')

@section('content')
<h2>All Orders</h2>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Name</th><th>Total</th><th>Status</th><th>Action</th>
</tr>

@foreach($orders as $order)
<tr>
<td>{{ $order->id }}</td>
<td>{{ $order->name }}</td>
<td>{{ $order->total }} Tk</td>
<td>{{ $order->status }}</td>
<td>
<a href="{{ route('admin.orders.show',$order->id) }}">View</a>
</td>
</tr>
@endforeach
</table>

{{ $orders->links() }}
@endsection
