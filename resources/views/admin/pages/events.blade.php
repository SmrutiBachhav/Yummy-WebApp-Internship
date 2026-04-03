@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
    <div id="events-section" class="content-section">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Events Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-event"></i> Events</span>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Add New Event
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Event Name</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $index => $event)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $event->name }}</td>
                                @php
                                    $price = Number::currency($event->price, in: 'INR')
                                @endphp
                                <td>{{ $price}}</td>
                                <td>{{ $event->description}}</td>
                                <td> <img src="{{ asset('/uploads/'.$event->image) }}" class="img-thumbnail" width="200px"></td>
                                {{-- <td>
                                    @if($event->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td> --}}
                                <td>
                                    <a href="{{ route('admin.events.edit',$event->id) }}" class="btn btn-sm btn-success btn-action me-1">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy',$event->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger btn-action" onclick="return confirm('Do you realy want to Delete : |')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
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