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
            <h2 class="mb-0">Menu Items Management</h2>
        </div>
        
        <div class="card section-card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-card-list"></i> Menu Items</span>
                    <div class="d-flex gap-2">
                        {{-- <a href="{{ route('category.create') }}" class="btn btn-sm btn-warning"     >
                            <i class="bi bi-plus-circle"></i> Add New Category
                        </a> --}}

                        {{-- <select class="form-control" name="operation">
                            <option value="">Category</option>
                            <option value="create"><a href="{{ route('category.create') }}" >Create new Category</a></option>
                            <option value="show">Show existing Categories</option>
                        </select> --}}

                        <div class="dropdown">
                            <button class="btn btn-warning dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-plus-circle"></i> Category
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.menu.category.create') }}">Create new Category</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.menu.category.index') }}">Show existing Categories</a></li>
                            </ul>
                        </div>
                                
                        {{-- <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                            <i class="bi bi-plus-circle"></i> Add New Item
                        </button> --}}
                        <a href="{{ route('admin.menu.dish.create') }}"
                            class="btn btn-sm btn-gradient d-flex align-items-center gap-2 shadow-sm add-dish-btn">
                                <i class="bi bi-plus-circle"></i>
                                <span>Add New Dish</span>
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
                                <th>Item Name</th>
                                <th>Category Id</th>
                                <th>Price</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dishes as $index => $dish)
                            <tr>
                                @php
                                    $price = Number::currency($dish->price, in: 'INR')
                                @endphp
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $dish->name }}</td>
                                <td>{{ $dish->category->name }}</td>
                                <td>{{ $price }}</td>
                                <td>
                                    <img src="{{ asset('/uploads/'.$dish->image) }}" class="img-thumbnail rounded" width="150">
                                </td>
                                <td>
                                    <a href="{{ route('admin.menu.dish.edit', $dish->id) }}" class="btn btn-warning  btn-sm">Edit</a>
                                    <form action="{{ route('admin.menu.dish.destroy', $dish->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Do you realy want to Delete : |')">
                                            Remove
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