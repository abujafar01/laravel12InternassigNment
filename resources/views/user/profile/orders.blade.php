@extends('layouts.app')
@section('content')
<h3>My Orders</h3>
<table>
<tr><th>ID</th><th>Total</th><th>Status</th><th>Action</th></tr>
@foreach($orders as $o)
<tr>
<td>{{ $o->id }}</td>
<td>{{ $o->total }}</td>
<td>{{ $o->status }}</td>
<td><a href="{{ route('user.orders.show',$o->id) }}">View</a></td>
</tr>
@endforeach
</table>
{{ $orders->links() }}
@endsection
