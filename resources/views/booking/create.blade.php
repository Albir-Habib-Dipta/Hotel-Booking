@extends('layouts.app')
@section('title', 'Book a Room - LuxStay Hotel')

@push('styles')
<style>
    .booking-header {
        background: linear-gradient(135deg, #1a3c5e, #2d6a9f);
        color: white;
        padding: 3rem 0 2rem;
        text-align: center;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 .2rem rgba(201,168,76,.25);
    }
    .room-option { cursor: pointer; transition: all .2s; }
    .room-option:hover { border-color: var(--accent) !important; background: #fffbf0; }
    .room-option.selected { border-color: var(--accent) !important; background: #fffbf0; }
    .price-summary { background: #f8f5ef; border-radius: 10px; padding: 1.5rem; }
    .price-total { font-size: 1.6rem; font-weight: 800; color: var(--primary); }
    .section-title { color: var(--primary); font-weight: 700; border-bottom: 2px solid var(--accent); padding-bottom: .4rem; margin-bottom: 1.5rem; display: inline-block; }
    .amenity-tag { background:#e9f0f8; border-radius:20px; padding:2px 10px; font-size:.75rem; color:#1a3c5e; margin:2px; display:inline-block; }
</style>
@endpush

@section('content')

<div class="booking-header">
    <h2 class="fw-bold"><i class="fas fa-calendar-plus me-2"></i>Book Your Room</h2>
    <p style="opacity:.8">Choose your room and fill in your details</p>
</div>

<div class="container py-5">

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
        @csrf
        <div class="row g-4">

            {{-- Left Column: Room + Guest Details --}}
            <div class="col-lg-8">

                {{-- Step 1: Select Room --}}
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title">Step 1 — Select a Room</h5>
                        @if($rooms->count())
                        <div class="row g-3">
                            @foreach($rooms as $room)
                            <div class="col-md-6">
                                <div class="card room-option border {{ old('room_id') == $room->id || request('room') == $room->id ? 'selected' : '' }}"
                                     onclick="selectRoom({{ $room->id }}, {{ $room->price_per_night }})">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong>Room {{ $room->room_number }}</strong>
                                            <span class="badge bg-primary">{{ ucfirst($room->room_type) }}</span>
                                        </div>
                                        <p class="text-muted small mb-2">{{ $room->description }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small><i class="fas fa-users me-1 text-muted"></i>{{ $room->capacity }} guests</small>
                                            <strong style="color:var(--accent)">${{ number_format($room->price_per_night, 0) }}/night</strong>
                                        </div>
                                        @if($room->amenities)
                                        <div class="mt-2">
                                            @foreach(array_slice(json_decode($room->amenities, true), 0, 3) as $a)
                                                <span class="amenity-tag">{{ $a }}</span>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <input type="hidden" name="room_id" id="room_id" value="{{ old('room_id', request('room')) }}" required>
                        @else
                            <p class="text-muted">No rooms are currently available.</p>
                        @endif
                    </div>
                </div>

                {{-- Step 2: Dates & Guests --}}
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title">Step 2 — Dates & Guests</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-in Date</label>
                                <input type="date" name="check_in_date" id="check_in_date"
                                       class="form-control @error('check_in_date') is-invalid @enderror"
                                       value="{{ old('check_in_date') }}"
                                       min="{{ date('Y-m-d') }}" required onchange="calcPrice()">
                                @error('check_in_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Check-out Date</label>
                                <input type="date" name="check_out_date" id="check_out_date"
                                       class="form-control @error('check_out_date') is-invalid @enderror"
                                       value="{{ old('check_out_date') }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" required onchange="calcPrice()">
                                @error('check_out_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Number of Guests</label>
                                <input type="number" name="num_guests"
                                       class="form-control @error('num_guests') is-invalid @enderror"
                                       value="{{ old('num_guests', 1) }}" min="1" max="10" required>
                                @error('num_guests')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 3: Guest Details --}}
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <h5 class="section-title">Step 3 — Guest Information</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="guest_name"
                                       class="form-control @error('guest_name') is-invalid @enderror"
                                       value="{{ old('guest_name', Auth::user()->name) }}" required>
                                @error('guest_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="guest_email"
                                       class="form-control @error('guest_email') is-invalid @enderror"
                                       value="{{ old('guest_email', Auth::user()->email) }}" required>
                                @error('guest_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" name="guest_phone"
                                       class="form-control @error('guest_phone') is-invalid @enderror"
                                       value="{{ old('guest_phone', Auth::user()->phone ?? '') }}" required>
                                @error('guest_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Special Requests <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea name="special_requests" class="form-control" rows="3"
                                          placeholder="Any special requirements, dietary needs, or accessibility requests...">{{ old('special_requests') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Price Summary --}}
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 90px;">
                    <div class="card-header py-3" style="background:var(--primary); color:white; border-radius:12px 12px 0 0;">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-receipt me-2"></i>Booking Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="price-summary mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Room:</span>
                                <strong id="summary-room">Not selected</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Rate:</span>
                                <span id="summary-rate">—</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Nights:</span>
                                <span id="summary-nights">—</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Total:</span>
                                <span class="price-total" id="summary-total">$0</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold" id="submitBtn">
                            <i class="fas fa-check-circle me-2"></i>Confirm Booking
                        </button>
                        <p class="text-muted small text-center mt-2 mb-0">
                            <i class="fas fa-shield-alt me-1"></i>Your booking is secure
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    let selectedRoomId   = {{ old('room_id', request('room', 'null')) }};
    let selectedRoomRate = 0;
    const roomPrices = {
        @foreach($rooms as $room)
        {{ $room->id }}: { price: {{ $room->price_per_night }}, number: '{{ $room->room_number }}', type: '{{ ucfirst($room->room_type) }}' },
        @endforeach
    };

    function selectRoom(id, price) {
        selectedRoomId   = id;
        selectedRoomRate = price;
        document.getElementById('room_id').value = id;
        document.querySelectorAll('.room-option').forEach(el => el.classList.remove('selected'));
        event.currentTarget.classList.add('selected');
        updateSummary();
    }

    function calcPrice() { updateSummary(); }

    function updateSummary() {
        const checkIn  = document.getElementById('check_in_date').value;
        const checkOut = document.getElementById('check_out_date').value;

        if (selectedRoomId && roomPrices[selectedRoomId]) {
            const r = roomPrices[selectedRoomId];
            document.getElementById('summary-room').textContent = 'Room ' + r.number + ' (' + r.type + ')';
            document.getElementById('summary-rate').textContent = '$' + r.price.toFixed(2) + '/night';
        }

        if (checkIn && checkOut) {
            const nights = Math.round((new Date(checkOut) - new Date(checkIn)) / 86400000);
            if (nights > 0 && selectedRoomRate > 0) {
                const total = nights * selectedRoomRate;
                document.getElementById('summary-nights').textContent = nights + ' night(s)';
                document.getElementById('summary-total').textContent  = '$' + total.toFixed(2);
            }
        }
    }

    // Init on load if values exist
    if (selectedRoomId && roomPrices[selectedRoomId]) {
        selectedRoomRate = roomPrices[selectedRoomId].price;
        document.querySelectorAll('.room-option').forEach(el => {
            if (el.dataset && el.getAttribute('onclick') && el.getAttribute('onclick').includes(selectedRoomId + ',')) {
                el.classList.add('selected');
            }
        });
        updateSummary();
    }
</script>
@endpush
