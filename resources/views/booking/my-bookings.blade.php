@extends('layouts.app')
@section('title', 'My Bookings - LuxStay Hotel')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a3c5e, #2d6a9f);
        color: white;
        padding: 3rem 0 2rem;
        text-align: center;
    }
    .booking-card { border-radius: 12px; transition: box-shadow .2s; }
    .booking-card:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
    .status-badge { border-radius: 20px; padding: 5px 14px; font-size: .8rem; font-weight: 600; }
    .badge-pending   { background: #fff3cd; color: #856404; }
    .badge-confirmed { background: #d1e7dd; color: #0f5132; }
    .badge-cancelled { background: #f8d7da; color: #842029; }
    .badge-completed { background: #cff4fc; color: #055160; }
    .nights-bubble {
        background: var(--accent);
        color: white;
        border-radius: 50%;
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        font-weight: 700;
        font-size: .75rem;
        text-align: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h2 class="fw-bold"><i class="fas fa-list me-2"></i>My Bookings</h2>
    <p style="opacity:.8">Manage all your hotel reservations</p>
</div>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-muted">{{ $bookings->total() }} booking(s) found</h5>
        <a href="{{ route('bookings.create') }}" class="btn btn-gold">
            <i class="fas fa-plus me-2"></i>New Booking
        </a>
    </div>

    @if($bookings->count())
        <div class="row g-3">
            @foreach($bookings as $booking)
            <div class="col-12">
                <div class="card booking-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center g-3">

                            {{-- Nights Bubble --}}
                            <div class="col-auto">
                                @php
                                    $nights = \Carbon\Carbon::parse($booking->check_in_date)->diffInDays(\Carbon\Carbon::parse($booking->check_out_date));
                                @endphp
                                <div class="nights-bubble">
                                    <span style="font-size:1rem">{{ $nights }}</span>
                                    <span>night{{ $nights != 1 ? 's' : '' }}</span>
                                </div>
                            </div>

                            {{-- Room Info --}}
                            <div class="col">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h6 class="mb-0 fw-bold">
                                        Room {{ $booking->room->room_number ?? 'N/A' }}
                                        — {{ ucfirst($booking->room->room_type ?? '') }}
                                    </h6>
                                    <span class="status-badge badge-{{ $booking->status }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                                <div class="text-muted small">
                                    <i class="fas fa-sign-in-alt me-1"></i>
                                    <strong>Check-in:</strong> {{ \Carbon\Carbon::parse($booking->check_in_date)->format('D, d M Y') }}
                                    &nbsp;&nbsp;
                                    <i class="fas fa-sign-out-alt me-1"></i>
                                    <strong>Check-out:</strong> {{ \Carbon\Carbon::parse($booking->check_out_date)->format('D, d M Y') }}
                                </div>
                                <div class="text-muted small mt-1">
                                    <i class="fas fa-users me-1"></i>{{ $booking->num_guests }} guest(s)
                                    @if($booking->special_requests)
                                        &nbsp; <i class="fas fa-comment me-1"></i><em>{{ Str::limit($booking->special_requests, 60) }}</em>
                                    @endif
                                </div>
                            </div>

                            {{-- Price + Action --}}
                            <div class="col-auto text-end">
                                <div class="fw-bold fs-5 mb-2" style="color:var(--primary)">
                                    ${{ number_format($booking->total_price, 2) }}
                                </div>
                                @if(in_array($booking->status, ['pending', 'confirmed']))
                                    <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $bookings->links() }}
        </div>

    @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
            <h5 class="text-muted">No bookings yet</h5>
            <p class="text-muted mb-4">You haven't made any reservations. Start exploring our rooms!</p>
            <a href="{{ route('bookings.create') }}" class="btn btn-gold btn-lg">
                <i class="fas fa-calendar-plus me-2"></i>Book Your First Room
            </a>
        </div>
    @endif

</div>
@endsection
