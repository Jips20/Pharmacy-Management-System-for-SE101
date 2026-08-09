@extends('admin.layouts.plain')

@section('content')
<h1>Reset Password</h1>
<p class="account-subtitle">Enter your new password below.</p>

<!-- Form -->
<form action="{{ route('password.update') }}" method="POST">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group">
        <input
            class="form-control"
            name="email"
            type="email"
            value="{{ $email }}"
            placeholder="Email"
            readonly
        >
    </div>

    <div class="form-group">
        <input
            class="form-control"
            name="password"
            type="password"
            placeholder="Enter new password"
            required
        >
    </div>

    <div class="form-group">
        <input
            class="form-control"
            name="password_confirmation"
            type="password"
            placeholder="Confirm new password"
            required
        >
    </div>

    <div class="form-group mb-0">
        <button class="btn btn-primary btn-block" type="submit">
            Reset Password
        </button>
    </div>
</form>
<!-- /Form -->

<div class="text-center dont-have">
    Remember your password?
    <a href="{{ route('login') }}">Login</a>
</div>
@endsection