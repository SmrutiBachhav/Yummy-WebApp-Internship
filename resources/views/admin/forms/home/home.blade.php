@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
<!-- Menu Section -->

    <div id="menu-section" >
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Home Content Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-card-list"></i> Content </span>
                    <div class="d-flex gap-2">     
                        <a href="{{ route('admin.home.edit', $home->id) }}"
                            class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                                <span>Edit Home Content</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                {{-- <th>Id</th> --}}
                                <th>Tagline</th>
                                <th>Description</th>
                                <th>Image</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                {{-- <td>{{ $index + 1 }}</td> --}}
                                <td>{{ $home->tagline }}</td>
                                <td>{{ $home->description }}</td>
                                <td>
                                    <img src="{{ asset('/uploads/'.$home->image) }}" class="img-thumbnail rounded" width="150">
                                </td>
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