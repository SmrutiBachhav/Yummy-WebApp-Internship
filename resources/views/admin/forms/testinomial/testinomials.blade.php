@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
    <div id="menu-section" >
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Testinomials Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-card-list"></i> Testinomials </span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.testinomial.create') }}" class="btn btn-sm btn-warning"     >
                            <i class="bi bi-plus-circle"></i> Add New Testinomial
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Author</th>
                                <th>Job</th>
                                <th>Feedback</th>
                                <th>Rating /5</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($testinomials as $index => $testinomial)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $testinomial->author }}</td>
                                <td>{{ $testinomial->job }}</td>
                                <td style="max-width: 300px; wor-wrap: break-word;">{{ $testinomial->feedback }}</td>
                                <td>{{ $testinomial->rating }}</td>
                                <td>
                                    <img src="{{ asset('/uploads/'.$testinomial->image) }}" class="img thumbnail rounded" width="200" >
                                </td>
                                <td>
                                    <a href="{{ route('admin.testinomial.edit',$testinomial->id) }}" class="btn btn-warning  btn-sm">Edit</a>
                                    {{-- <a href="{{ route('admin.menu.category.destroy',$category->id) }}" class="btn btn-danger btn-sm">Delete</a> --}}
                                    <form action="{{ route('admin.testinomial.destroy',$testinomial->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Do you realy want to Delete : |')">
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
    <script serc="{{ asset('admin/js/admin.js') }}"></script>
@endpush