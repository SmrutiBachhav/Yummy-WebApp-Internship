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
                        <h1>Update Testinomial</h1>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.testinomial.update',$testinomial->id) }}" method="POST"  enctype="multipart/form-data">
                            @csrf 
                            {{-- csrf to get data from form --}}
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Author</label>
                                <input type="text" class="form-control" name="author" value="{{ old('author',$testinomial->author) }}">
                                <span class="text-danger">
                                    @error('author')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  
                            
                            <div class="mb-3">
                                <label class="form-label">Job</label>
                                <input type="text" class="form-control" name="job" value="{{ old('job',$testinomial->job) }}">
                                <span class="text-danger">
                                    @error('job')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  
                            
                            <div class="mb-3">
                                <label class="form-label">Feedback</label>
                                <input type="text" class="form-control" name="feedback" value="{{ old('feedback',$testinomial->feedback) }}">
                                <span class="text-danger">
                                    @error('feedback')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <input type="number" step="0.5" min="0" max="5" class="form-control" name="rating" value="{{ old('rating',$testinomial->rating) }}">
                                <span class="text-danger">
                                    @error('rating')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image">
                                @if($testinomial->image)
                                    <img src="{{ asset('uploads/'.$testinomial->image) }}" class="img-thumbnail mt-2" width="200">
                                @endif
                                <span class="text-danger">
                                    @error('image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.testinomial.index') }}" class="btn btn-secondary btn-sm mb-3 mt-3">Back</a>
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