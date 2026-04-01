@extends('layouts.master')

@section('title', 'Welcome')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <div class="card">
            <div class="card-body">
                <h1 class="display-4">Welcome to Midterm25 Store</h1>
                <p class="lead">Your one-stop shop for all your needs!</p>
                <hr class="my-4">
                
                @guest
                    <p>Please login or register to start shopping.</p>
                    <div class="d-grid gap-2 d-md-block">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg">Register</a>
                    </div>
                @else
                    <p>Welcome back, {{ auth()->user()->name }}!</p>
                    <div class="d-grid gap-2 d-md-block">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Go to Dashboard</a>
                        <a href="{{ route('products_list') }}" class="btn btn-success btn-lg">Browse Products</a>
                    </div>
                @endguest
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Easy Shopping</h5>
                        <p class="card-text">Browse our wide selection of products and make purchases easily.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Credit System</h5>
                        <p class="card-text">Manage your credit balance and track your purchases.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Secure & Safe</h5>
                        <p class="card-text">Your transactions are secure and your data is protected.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection