@extends('admin.layouts.app')

@section('title', 'Order Details')
@section('page-title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-eye me-2"></i>Order: {{ $order->order_number }}</h2>
    <div>
        <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning me-2"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="stats-card">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Order Number:</label>
                <p class="form-control-plaintext"><strong>{{ $order->order_number }}</strong></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <p class="form-control-plaintext">
                    <span class="badge bg-primary fs-6">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                </p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Customer:</label>
                <p class="form-control-plaintext">{{ $order->user->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Shop:</label>
                <p class="form-control-plaintext">{{ $order->shop->name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Total Amount:</label>
                <p class="form-control-plaintext"><span class="badge bg-success fs-6">₹{{ number_format($order->total, 2) }}</span></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label fw-bold">Payment Status:</label>
                <p class="form-control-plaintext">
                    @if($order->payment_status == 'paid')
                        <span class="badge bg-success fs-6">Paid</span>
                    @else
                        <span class="badge bg-warning fs-6">{{ ucfirst($order->payment_status) }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
    
    @if($order->orderItems->count() > 0)
        <h5 class="mt-4 mb-3">Order Items</h5>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td>₹{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
