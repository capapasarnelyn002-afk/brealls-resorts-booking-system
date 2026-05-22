<div class="form-grid">
    <div><label>Name</label><input name="name" value="{{ old('name', $user?->name) }}" required></div>
    <div><label>Email</label><input type="email" name="email" value="{{ old('email', $user?->email) }}" required></div>
    <div><label>Phone</label><input name="phone" value="{{ old('phone', $user?->phone) }}"></div>
    <div><label>Address</label><input name="address" value="{{ old('address', $user?->address) }}"></div>
    <div>
        <label>Role</label>
        <select name="role" required>
            @foreach(['admin' => 'Administrator', 'staff' => 'Staff/Receptionist', 'customer' => 'Customer/Guest'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user?->role) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Status</label>
        <select name="status" required>
            @foreach(['active', 'inactive'] as $value)
                <option value="{{ $value }}" @selected(old('status', $user?->status ?? 'active') === $value)>{{ ucfirst($value) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Password {{ $user ? '(leave blank to keep current)' : '' }}</label>
        <input type="password" name="password" {{ $user ? '' : 'required' }}>
    </div>
</div>
<div style="margin-top:16px;"></div>
