@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('My Profile') }}</div>

                <div class="card-body">
                    <div class="row mb-3">
                        <label class="col-sm-3">Name:</label>
                        <div class="col-sm-9">
                            <strong>{{ $user->name }}</strong>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3">Email:</label>
                        <div class="col-sm-9">
                            <strong>{{ $user->email }}</strong>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3">Role:</label>
                        <div class="col-sm-9">
                            <span class="badge {{ $user->isAdmin() ? 'bg-danger' : 'bg-primary' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3">Member Since:</label>
                        <div class="col-sm-9">
                            <strong>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</strong>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="{{ route('home') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
