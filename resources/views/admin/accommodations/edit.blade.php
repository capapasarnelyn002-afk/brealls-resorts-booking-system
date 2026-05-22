@extends('layouts.app')

@section('content')

<div class="card">

    <h1>Edit Accommodation</h1>

    @include('components.form-errors')

    <form method="POST"
          action="{{ route('admin.accommodations.update', $accommodation) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <!-- CODE -->
            <div>
                <label>Code</label>

                <input type="text"
                       name="code"
                       value="{{ old('code', $accommodation->code) }}"
                       required>
            </div>

            <!-- TYPE -->
            <div>
                <label>Type</label>

                <select name="type" required>

                    <option value="room"
                        @selected(old('type', $accommodation->type) == 'room')>
                        Room
                    </option>

                    <option value="cottage"
                        @selected(old('type', $accommodation->type) == 'cottage')>
                        Cottage
                    </option>

                </select>
            </div>

            <!-- NAME -->
            <div>
                <label>Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $accommodation->name) }}"
                       required>
            </div>

            <!-- CAPACITY -->
            <div>
                <label>Capacity</label>

                <input type="number"
                       min="1"
                       name="capacity"
                       value="{{ old('capacity', $accommodation->capacity) }}"
                       required>
            </div>

            <!-- PRICE -->
            <div>
                <label>Price Per Night / Use</label>

                <input type="number"
                       step="0.01"
                       min="0"
                       name="price_per_night"
                       value="{{ old('price_per_night', $accommodation->price_per_night) }}"
                       required>
            </div>

            <!-- STATUS -->
            <div>
                <label>Status</label>

                <select name="status" required>

                    <option value="available"
                        @selected(old('status', $accommodation->status) == 'available')>
                        Available
                    </option>

                    <option value="unavailable"
                        @selected(old('status', $accommodation->status) == 'unavailable')>
                        Unavailable
                    </option>

                    <option value="maintenance"
                        @selected(old('status', $accommodation->status) == 'maintenance')>
                        Maintenance
                    </option>

                </select>
            </div>

        </div>

        <!-- DESCRIPTION -->
        <div style="margin-top:15px;">

            <label>Description</label>

            <textarea name="description"
                      rows="4">{{ old('description', $accommodation->description) }}</textarea>

        </div>

        <!-- FEATURES -->
        <div style="margin-top:15px;">

            <label>Features (comma separated)</label>

            <input type="text"
                   name="features"
                   value="{{ old('features', is_array($accommodation->features) ? implode(', ', $accommodation->features) : $accommodation->features) }}">

        </div>

        <!-- IMAGE -->
        <div style="margin-top:15px;">

            <label>Accommodation Image</label>

            <input type="file"
                   name="image"
                   accept="image/*">

            @if($accommodation->image)

                <div style="margin-top:10px;">

                    <img src="{{ asset('storage/' . $accommodation->image) }}"
                         alt="{{ $accommodation->name }}"
                         style="
                            width:250px;
                            border-radius:10px;
                            border:1px solid #ddd;
                         ">

                </div>

            @endif

        </div>

        <!-- BUTTON -->
        <div style="margin-top:20px;">

            <button class="btn" type="submit">
                Update Accommodation
            </button>

            <a href="{{ route('admin.accommodations.index') }}"
               class="btn secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection