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
                        <h1>Edit Home Page</h1>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.home.update',$home->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf 
                            {{-- csrf to get data from form --}}
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Tagline</label>
                                <input type="text" class="form-control" name="name" value="{{ old('tagline', $home->tagline) }}">
                                <span class="text-danger">
                                    @error('tagline')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <input type="text" class="form-control" name="description" value="{{ old('description',  $home->description) }}">
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image">
                                @if($home->image)
                                    <img src="{{ asset('uploads/'.$home->image) }}" class="img-thumbnail mt-2" width="200">
                                @endif
                                <span class="text-danger">
                                    @error('image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.home.index') }}" class="btn btn-secondary btn-sm mb-3 mt-3">Back</a>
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