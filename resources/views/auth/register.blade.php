@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 720px; margin: 0 auto;">
    <h2>Customer Registration</h2>
    <p class="muted">Create a guest account to reserve rooms and cottages.</p>
    @include('components.form-errors')
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-grid">
            <div><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
            <div><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
            <div><label>Phone</label><input name="phone" value="{{ old('phone') }}"></div>
            <div><label>Address</label><input name="address" value="{{ old('address') }}"></div>
            <div><label>Password</label><input type="password" name="password" required></div>
            <div><label>Confirm Password</label><input type="password" name="password_confirmation" required></div>
        </div>
        <div style="margin-top:16px;">
            <button class="btn" type="submit">Register</button>
            <a href="{{ route('login') }}" style="margin-left:10px;">Already have an account?</a>
        </div>
    </form>
</div>
@endsection
