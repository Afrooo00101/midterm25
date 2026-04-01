@extends('layouts.master')

@section('title', 'Roles and Permissions')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4>Roles and Permissions</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Note:</strong> This page displays all roles and their associated permissions.
                </div>
                
                @foreach($roles as $role)
                <div class="card mb-3">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">{{ $role->name }} Role</h5>
                    </div>
                    <div class="card-body">
                        @if($role->permissions->count() > 0)
                            <h6>Permissions:</h6>
                            <div class="row">
                                @foreach($role->permissions as $permission)
                                <div class="col-md-3 mb-2">
                                    <span class="badge bg-success">{{ $permission->name }}</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No specific permissions assigned to this role.</p>
                        @endif
                    </div>
                </div>
                @endforeach
                
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5>All Available Permissions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($permissions as $permission)
                            <div class="col-md-3 mb-2">
                                <span class="badge bg-primary">{{ $permission->name }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection