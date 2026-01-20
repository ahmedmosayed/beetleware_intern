@extends('admin.layout')

@section('admin-title', 'Admin Dashboard')

@section('admin-content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2 class="text-primary">{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Admins</h5>
                <h2 class="text-success">{{ $adminCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Regular Users</h5>
                <h2 class="text-info">{{ $userCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Quick Actions</h5>
    </div>
    <div class="card-body">
        <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
            <i class="fas fa-list"></i> View All Users
        </a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Create New User
        </a>
    </div>
</div>
@endsection
