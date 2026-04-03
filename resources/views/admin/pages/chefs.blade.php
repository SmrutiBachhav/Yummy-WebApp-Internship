@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
<!-- Chefs Section -->
    <div id="chefs-section" class="content-section" >
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Chefs Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people"></i> Chefs Team</span>
                    <a href="{{ route('admin.chefs.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Add New Chef
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>description</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chefs as $index => $chef)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $chef->name }}</td>
                                <td>{{ $chef->position }}</td>
                                <td style="max-width: 300px; wor-wrap: break-word;">{{ $chef->description }}</td>
                                {{-- <td>
                                    @if($chef->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td> --}}
                                <td>
                                    <img src="{{ asset('/uploads/'.$chef->image) }}" class="img-thumbnail rounded" width="200">
                                </td>
                                <td>
                                    <a href="{{ route('admin.chefs.edit',$chef->id) }}" class="btn btn-sm btn-success btn-action me-1">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.chefs.destroy',$chef->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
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