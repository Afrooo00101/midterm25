@extends('layouts.master')

@section('title', 'My Profile')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>My Profile</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Name:</strong> {{ $user->name }}
                </div>
                <div class="mb-3">
                    <strong>Email:</strong> {{ $user->email }}
                </div>
                <div class="mb-3">
                    <strong>Credit Balance:</strong> 
                    <span class="h4 text-success">${{ number_format($user->credit, 2) }}</span>
                </div>
                <div class="mb-3">
                    <strong>Role:</strong> 
                    @foreach($user->getRoleNames() as $role)
                        <span class="badge bg-primary">{{ $role }}</span>
                    @endforeach
                </div>
                <div class="mb-3">
                    <strong>Member Since:</strong> {{ $user->created_at->format('F d, Y') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection