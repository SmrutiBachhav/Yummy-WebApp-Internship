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
            <h2 class="mb-0">Features Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-event"></i> Features</span>
                    <a href="{{ route('admin.mainfeatures.create') }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle"></i> Add New Feature
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Feature</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($features as $index => $feature)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $feature->feature }}</td>
                                <td>{{ $feature->description}}</td>

                                <td>
                                    <a href="{{ route('admin.mainfeatures.edit',$feature->id) }}" class="btn btn-sm btn-success btn-action me-1">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.mainfeatures.destroy',$feature->id) }}" method="POST" style="display: inline;">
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