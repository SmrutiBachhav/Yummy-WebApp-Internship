@extends('admin.layouts.mainLayout.masterLayout')

@push('style')
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush

@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-header">
                        <h1>Edit Dish for Menu</h1>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.menu.dish.update',$dish->id) }}" method="POST"  enctype="multipart/form-data">
                            @csrf 
                            {{-- csrf to get data from form --}}
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $dish->name) }}">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Category </label>
                                <select name="category" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $key => $category)
                                        <option value="{{ $category->id }}" {{ old('category', $dish->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <span class="text-danger">
                                    @error('category')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <input type="text" class="form-control" name="description" value="{{ old('description',  $dish->description) }}">
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" step="0.01" min="0" class="form-control" name="price" value="{{ old('price', $dish->price) }}">
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image">
                                @if($dish->image)
                                    <img src="{{ asset('uploads/'.$dish->image) }}" class="img-thumbnail mt-2" width="200">
                                @endif
                                <span class="text-danger">
                                    @error('image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.menu.dish.index') }}" class="btn btn-secondary btn-sm mb-3 mt-3">Back</a>
                            </div>  
                        </form>
                    </div>
                </div>      
                <div class="row">
                    <div class="col-6">
                        @if(session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @elseif(session('erorr'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                </div>
                
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('admin/js/admin.js') }}"></script>
@endpush