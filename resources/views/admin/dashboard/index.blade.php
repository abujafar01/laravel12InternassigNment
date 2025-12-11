@extends('layouts.app')
@section('content')
<div class="container">
<h1>Admin Dashboard</h1>
<div class="row">
<div class="col-md-4"><div class="card p-3">Total Orders: {{ $totalOrders }}</div></div>
<div class="col-md-4"><div class="card p-3">Total Sales: {{ number_format($totalSales,2) }} Tk</div></div>
<div class="col-md-4"><div class="card p-3">Today Sales: {{ number_format($todaySales,2) }} Tk</div></div>
</div>


<div class="mt-4 card p-3">
<canvas id="salesChart"></canvas>
</div>
</div>
@endsection


@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = {!! json_encode($labels) !!};
const data = {!! json_encode($data) !!};
const ctx = document.getElementById('salesChart');
new Chart(ctx, {
type: 'line',
data: { labels: labels, datasets: [{ label: 'Sales (Tk)', data: data, fill:false, tension:0.1 }] },
});
</script>
@endsection
