@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<div style="
    background: linear-gradient(135deg, #0f9b8e, #20b2aa);
    color: white;
    padding: 40px;
    border-radius: 20px;
    margin-bottom: 35px;
">

    <h1 style="
        font-size: 52px;
        font-weight: bold;
        line-height: 1.2;
        margin-bottom: 18px;
    ">
        Web-Based Brealls Resorts Lodge and Cottage Booking System
    </h1>

    <p style="
        font-size: 17px;
        max-width: 850px;
        line-height: 1.8;
        margin-bottom: 25px;
    ">
        Reserve rooms and cottages online, track booking status,
        and let Brealls staff manage guest reservations,
        check-in, payments, and resort accommodation usage
        from one centralized platform.
    </p>

    <a href="{{ route('dashboard') }}"
       class="btn"
       style="
            background:#0b766d;
            color:white;
            padding:12px 22px;
            border-radius:10px;
            text-decoration:none;
            font-weight:bold;
       ">
        Open Dashboard
    </a>

</div>

<!-- ACCOMMODATIONS -->
<h2 style="margin-bottom:20px;">
    Available Rooms and Cottages
</h2>

<div style="
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap:20px;
">

    @foreach($accommodations as $item)

        <div style="
            background:white;
            border:1px solid #ddd;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        ">

            <!-- IMAGE -->
            @if($item->image)

                <img src="{{ asset('storage/' . $item->image) }}"
                     alt="{{ $item->name }}"
                     style="
                        width:100%;
                        height:220px;
                        object-fit:cover;
                     ">

            @else

                <img src="{{ asset('images/default-room.jpg') }}"
                     alt="Default Room"
                     style="
                        width:100%;
                        height:220px;
                        object-fit:cover;
                     ">

            @endif

            <!-- CONTENT -->
            <div style="padding:18px;">

                <!-- STATUS -->
                <span style="
                    background:#d4edda;
                    color:#155724;
                    padding:5px 10px;
                    border-radius:6px;
                    font-size:12px;
                    font-weight:bold;
                    display:inline-block;
                    margin-bottom:12px;
                ">
                    {{ ucfirst($item->type) }}
                    •
                    {{ ucfirst($item->status) }}
                </span>

                <!-- NAME -->
                <h3 style="
                    margin-bottom:10px;
                    font-size:24px;
                    font-weight:bold;
                ">
                    {{ $item->name }}
                </h3>

                <!-- DESCRIPTION -->
                <p style="
                    color:#555;
                    line-height:1.6;
                    margin-bottom:15px;
                ">
                    {{ $item->description }}
                </p>

                <!-- DETAILS -->
                <p>
                    <strong>Code:</strong>
                    {{ $item->code }}
                </p>

                <p>
                    <strong>Capacity:</strong>
                    {{ $item->capacity }} guests
                </p>

                <p>
                    <strong>Rate:</strong>
                    ₱{{ number_format($item->price_per_night, 2) }}
                </p>

                <!-- FEATURES -->
                <p style="margin-top:10px;">

                    <strong>Features:</strong>

                    @if(is_array($item->features))
                        {{ implode(', ', $item->features) }}
                    @else
                        {{ $item->features }}
                    @endif

                </p>

            </div>

        </div>

    @endforeach

</div>

@endsection