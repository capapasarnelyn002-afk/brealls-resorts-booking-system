@extends('layouts.app')

@section('content')
<div class="section-title">
    <h1>User Accounts</h1>
    <a href="{{ route('admin.users.create') }}" class="btn">Add User</a>
</div>
<div class="card">
    <table>
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge">{{ $user->role }}</span></td>
                <td><span class="badge {{ $user->status === 'active' ? 'available' : 'unavailable' }}">{{ $user->status }}</span></td>
                <td class="actions">
                    <a class="btn small secondary" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                        @csrf @method('DELETE')
                        <button class="btn small danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No users found.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $users->links() }}</div>
</div>
@endsection
