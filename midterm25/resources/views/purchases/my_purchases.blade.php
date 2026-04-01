@extends('layouts.master')

@section('title', 'My Purchases')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>My Purchase History</h4>
            </div>
            <div class="card-body">
                @if($purchases->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price per Unit</th>
                                    <th>Total</th>
                                    <th>Purchase Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchases as $purchase)
                                <tr>
                                    <td>{{ $purchase->product->name }}</td>
                                    <td>{{ $purchase->quantity }}</td>
                                    <td>${{ number_format($purchase->product->price, 2) }}</td>
                                    <td><strong>${{ number_format($purchase->total_price, 2) }}</strong></td>
                                    <td>{{ $purchase->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <p>You haven't made any purchases yet.</p>
                        <a href="{{ route('products_list') }}" class="btn btn-primary">Browse Products</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection