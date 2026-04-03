@extends('admin.layouts.mainLayout.masterlayout')

@push('style')
        <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
@endpush
@section('sidebar')
    @include('admin.layouts.sidebar')
@endsection

@section('content')
            <div id="dashboard-section" class="content-section">
                <h2 class="mb-4">Dashboard Overview</h2>
                
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card primary">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Total Chefs</p>
                                    <h3 class="mb-0">{{ $totalChefs ?? 12 }}</h3>
                                </div>
                                <i class="bi bi-people-fill text-primary" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card success">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Menu Items</p>
                                    <h3 class="mb-0">{{ $totalMenuItems ?? 45 }}</h3>
                                </div>
                                <i class="bi bi-card-list text-success" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card warning">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Events</p>
                                    <h3 class="mb-0">{{ $totalEvents ?? 8 }}</h3>
                                </div>
                                <i class="bi bi-calendar-event text-warning" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="stat-card info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 small">Bookings</p>
                                    <h3 class="mb-0">{{ $totalBookings ?? 23 }}</h3>
                                </div>
                                <i class="bi bi-clipboard-check text-info" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="card section-card">
                    <div class="card-header">
                        <i class="bi bi-activity"></i> Recent Activity
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                New booking received from John Doe
                                <small class="text-muted float-end">2 hours ago</small>
                            </div>
                            <div class="list-group-item">
                                <i class="bi bi-plus-circle text-primary me-2"></i>
                                New menu item added: Caesar Salad
                                <small class="text-muted float-end">5 hours ago</small>
                            </div>
                            <div class="list-group-item">
                                <i class="bi bi-pencil-square text-warning me-2"></i>
                                About section updated
                                <small class="text-muted float-end">1 day ago</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection