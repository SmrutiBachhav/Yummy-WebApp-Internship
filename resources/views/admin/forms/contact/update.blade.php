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
                        <h1>Update Contact Details</h1>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.contact.update',$contact->id) }}" method="POST"  enctype="multipart/form-data">
                            @csrf 
                            {{-- csrf to get data from form --}}
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea  class="form-control" name="address">{{ old('address', $contact->address) }}</textarea>
                                <span class="text-danger">
                                    @error('address')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="contact" value="{{ old('contact', $contact->contact) }}">
                                </select>

                                <span class="text-danger">
                                    @error('contact')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ old('email',  $contact->email) }}">
                                <span class="text-danger">
                                    @error('email')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>  

                            <div class="mb-3">
                                <label class="form-label">Opening Hours</label>
                                <input type="text" class="form-control" name="timings" value="{{ old('timings', $contact->timings) }}">
                                <span class="text-danger">
                                    @error('timings')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div> 
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.contact.index') }}" class="btn btn-secondary btn-sm mb-3 mt-3">Back</a>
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