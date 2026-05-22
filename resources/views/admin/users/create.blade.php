@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Add User Account</h1>
    @include('components.form-errors')
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        @include('admin.users.partials.form', ['user' => null])
        <button class="btn" type="submit">Save User</button>
        <a href="{{ route('admin.users.index') }}" class="btn secondary">Cancel</a>
    </form>
</div>
@endsection
