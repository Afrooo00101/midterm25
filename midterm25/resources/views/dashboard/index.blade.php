@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Dashboard</h4>
            </div>
            <div class="card-body">
                <h5>Welcome, {{ auth()->user()->name }}!</h5>
                <p>Your current credit balance: <strong>${{ number_format(auth()->user()->credit, 2) }}</strong></p>
                
                @role('Admin')
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-shield-alt"></i> You have administrator privileges.
                        <ul class="mt-2">
                            <li>Manage all products</li>
                            <li>View all customers</li>
                            <li>Create employee accounts</li>
                            <li>Manage roles and permissions</li>
                        </ul>
                    </div>
                @endrole
                
                @role('Employee')
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-user-tie"></i> You have employee privileges.
                        <ul class="mt-2">
                            <li>Add, edit, and delete products</li>
                            <li>View customer list</li>
                        </ul>
                    </div>
                @endrole
                
                @role('Customer')
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-shopping-cart"></i> You have customer privileges.
                        <ul class="mt-2">
                            <li>Browse and purchase products</li>
                            <li>View your purchase history</li>
                            <li>Check your credit balance</li>
                        </ul>
                    </div>
                    <a href="{{ route('products_list') }}" class="btn btn-primary">Browse Products</a>
                @endrole
            </div>
        </div>
    </div>
</div>
@endsection