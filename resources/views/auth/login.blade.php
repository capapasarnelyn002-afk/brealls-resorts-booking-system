@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 520px; margin: 0 auto;">
    <h2>Login</h2>
    <p class="muted">Access your Brealls Resorts account.</p>
    @include('components.form-errors')
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div style="margin-bottom:14px;">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div style="margin-bottom:14px;">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <label style="display:flex; gap:8px; align-items:center; font-weight:400; margin-bottom:16px;">
            <input type="checkbox" name="remember" value="1" style="width:auto;"> Remember me
        </label>
        <button class="btn" type="submit">Login</button>
        <a href="{{ route('register') }}" style="margin-left:10px;">Create customer account</a>
    </form>
</div>
@endsection
