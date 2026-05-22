<div class="form-grid">
    <div><label>Code</label><input name="code" value="{{ old('code', $accommodation?->code) }}" required></div>
    <div>
        <label>Type</label>
        <select name="type" required>
            @foreach(['room' => 'Room', 'cottage' => 'Cottage'] as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $accommodation?->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div><label>Name</label><input name="name" value="{{ old('name', $accommodation?->name) }}" required></div>
    <div><label>Capacity</label><input type="number" min="1" name="capacity" value="{{ old('capacity', $accommodation?->capacity ?? 1) }}" required></div>
    <div><label>Price Per Night / Use</label><input type="number" step="0.01" min="0" name="price_per_night" value="{{ old('price_per_night', $accommodation?->price_per_night ?? 0) }}" required></div>
    <div>
        <label>Status</label>
        <select name="status" required>
            @foreach(['available', 'unavailable', 'maintenance'] as $value)
                <option value="{{ $value }}" @selected(old('status', $accommodation?->status ?? 'available') === $value)>{{ ucfirst($value) }}</option>
            @endforeach
        </select>
    </div>
</div>
<div style="margin-top:14px;">
    <label>Description</label>
    <textarea name="description">{{ old('description', $accommodation?->description) }}</textarea>
</div>
<div style="margin-top:14px;">
    <label>Features, separated by comma</label>
    <input name="features" value="{{ old('features', $accommodation?->features ? implode(', ', $accommodation->features) : '') }}" placeholder="Aircon, Queen Bed, Poolside">
</div>
<div style="margin-top:16px;"></div>
