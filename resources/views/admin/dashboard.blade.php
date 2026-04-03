@extends('admin.layouts.mainLayout.masterlayout')

@push('style')
        <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    @endpush
@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
    @include('admin.pages.dashboardOverView')
    
@endsection

@push('script')
<script src="{{ asset('admin/js/admin.js') }}"></script>
@endpush



{{-- @extends('admin.layouts.mainLayout.masterlayout')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Yummy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @push('style')
        <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    @endpush
    
</head>
<body>

    <!-- Sidebar -->
    @section('sidebar')
    @include('admin.layouts.sidebar')    
    

    <!-- Main Content -->
    <div id="main-content">
        
        <!-- Top Header -->
        @section('header')
        @include('admin.layouts.header')
        
        
        <!-- Content Area -->
        <div class="content-area">

            <!-- Dashboard Section -->
            @section('dashboardOverView')
            @include('admin.pages.dashboardOverView')
            
            <!-- About Section -->
            @section('about')
            @include('admin.pages.about')
            
            <!-- Menu Section -->
            @section('menu')
            @include('admin.pages.menu')

            <!-- Chefs Section -->
            @section('chefs')
            @include('admin.pages.chefs')
            
            <!-- Gallery Section -->
            @section('gallery')
            @include('admin.pages.gallery')

            <!-- Contact Section -->
            @section('contact')
            @include('admin.pages.contact')
            
            <!-- Bookings Section -->
            @section('booking')
            @include('admin.pages.booking')
            
        </div>
    </div>
    
    @push('script')
        <link rel="stylesheet" href="admin/js/admin.js">
    @endpush
    
</body>
</html> --}}