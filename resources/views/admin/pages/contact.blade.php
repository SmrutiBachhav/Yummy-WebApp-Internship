@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
<!-- Contact Section -->
    <div id="contact-section" class="content-section">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Contact Information</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-envelope"></i> Contact Details</span>
                    <a href="{{ route('admin.contact.edit',$contact->id) }}" class="btn btn-m btn-warning">
                        <i class="bi bi-pencil-fill"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Field</th>
                                <th>Information</th>
                                {{-- <th style="width: 15%;">Actions</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Address</strong></td>
                                <td>{{ $contact->address }}</td>
                                {{-- <td>
                                    <button class="btn btn-sm btn-primary btn-action">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                </td> --}}
                            </tr>
                            <tr>
                                <td><strong>Phone</strong></td>
                                <td>{{ $contact->contact }}</td>
                                {{-- <td>
                                    <button class="btn btn-sm btn-primary btn-action">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                </td> --}}
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>{{ $contact->email }}</td>
                                {{-- <td>
                                    <button class="btn btn-sm btn-primary btn-action">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                </td> --}}
                            </tr>
                            <tr>
                                <td><strong>Opening Hours</strong></td>
                                <td>{{ $contact->timings }}</td>
                                {{-- <td>
                                    <button class="btn btn-sm btn-primary btn-action">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                </td> --}}
                            </tr>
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