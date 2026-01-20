@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h5 class="mb-4">Welcome, {{ auth()->user()->name }}!</h5>
                    <p>You are logged in successfully.</p>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Profile</h6>
                                    <p class="card-text">View and manage your profile</p>
                                    <a href="{{ route('profile') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-user"></i> Go to Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Users Directory</h6>
                                    <p class="card-text">View all registered users</p>
                                    <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-users"></i> Users List
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">Admin Panel</h6>
                                        <p class="card-text">Access the admin dashboard</p>
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger btn-sm">
                                            <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
