@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
<!-- Bookings Section -->
            <div id="bookings-section" class="content-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Table Bookings</h2>
                </div>
                
                <div class="card section-card">
                    <div class="card-header">
                        <span><i class="bi bi-clipboard-check"></i> Recent Bookings</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>People</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings ?? [] as $index => $booking)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $booking->name }}</td>
                                        <td>{{ $booking->phone }}</td>
                                        <td>{{ $booking->email }}</td>
                                        <td>{{ $booking->date }}</td>
                                        <td>{{ $booking->time }}</td>
                                        <td>{{ $booking->people }}</td>
                                        <td style="max-width: 300px; word-wrap: break-word;">{{ $booking->message }}</td>
                                        {{-- <td> --}}
                                            {{-- <a href="{{ route('admin.booking.approve', $booking->id) }}" class="btn btn-sm btn-success" onclick="this.disabled=true; this.form.submit();">
                                                Approve
                                            </a>

                                            <a href="{{ route('admin.booking.decline', $booking->id) }}"
                                            class="btn btn-sm btn-danger" onclick="this.disabled=true; this.form.submit();">
                                                Decline
                                            </a> --}}

                                        <td>
                                            @if($booking->status === 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($booking->status === 'declined')
                                                <span class="badge bg-danger">Declined</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($booking->status === 'pending')
                                                <form action="{{ route('admin.booking.approve', $booking->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success">Approve</button>
                                                </form>

                                                <form action="{{ route('admin.booking.decline', $booking->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-danger">Decline</button>
                                                </form>
                                            @else
                                                <button class="btn btn-sm btn-secondary" disabled>
                                                    Action Taken
                                                </button>
                                            @endif
                                        </td>

                                    </tr>
                                    @empty
                                    <tr>
                                        <td>1</td>
                                        <td>John Doe</td>
                                        <td>+91 9852365896</td>
                                        <td>john@example.com</td>
                                        <td>Feb 5, 2026</td>
                                        <td>7:00 PM</td>
                                        <td>4</td>
                                        <td>Book a table for dinner.</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-success btn-action me-1" title="Confirm">
                                                Approve
                                            </button>
                                            <button class="btn btn-sm btn-danger btn-action" title="Cancel">
                                                Decline
                                            </button>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

@endsection

@push('script')
    <script src="{{ asset('admin/js/admin.js') }}"></script>
@endpush