@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Edit User Account</h1>
    @include('components.form-errors')
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf @method('PUT')
        @include('admin.users.partials.form', ['user' => $user])
        <button class="btn" type="submit">Update User</button>
        <a href="{{ route('admin.users.index') }}" class="btn secondary">Cancel</a>
    </form>
</div>
@endsection
