@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
<!-- Gallery Section -->
    <div id="gallery-section" class="content-section">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Gallery Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-images"></i> Gallery Images</span>
                    <a  href="{{ route('admin.gallery.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Upload New Image
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Gallery Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($images as $index => $image)
                                <tr>
                                    <td>
                                        {{ $index + 1 }}
                                    </td>
                                    <td>
                                        <img src="{{ asset('/uploads/'.$image->image) }}" class="img-thumbnail rounded me-1" width="200px" >
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.gallery.edit', $image->id) }}" class="btn btn-sm btn-warning btn-action">Edit</a>
                                        <form action="{{ route('admin.gallery.destroy',$image->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Are you sure you want to delete?')">Delete</button>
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
            
{{-- 
@forelse($images as $image)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100">
                            <img src="{{ asset('storage/' . $image->path) }}" class="card-img-top" alt="{{ $image->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <p class="mb-2 small">{{ $image->title }}</p>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Gallery Image" style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <p class="mb-2 small">Sample Image 1</p>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100">
                            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Gallery Image" style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <p class="mb-2 small">Sample Image 2</p>
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforelse --}}