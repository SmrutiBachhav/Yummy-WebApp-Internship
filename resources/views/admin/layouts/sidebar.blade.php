<!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-logo">
            <h1>Yummy<span style="color: white;">.</span></h1>
            <p class="admin-badge mb-0">Admin Dashboard</p>
        </div>
        
        <div class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('dashboard') }}" data-section="dashboard">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.home.index') }}" data-section="features">
                        <i class="bi bi-house"></i>
                        <span>Home Content</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.about.page') }}" data-section="about">
                        <i class="bi bi-info-circle"></i>
                        <span>About Section</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.menu.dish.index') }}" data-section="menu">
                        <i class="bi bi-card-list"></i>
                        <span>Menu Items</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.testinomial.index') }}" data-section="testimonials">
                        <i class="bi bi-star-fill"></i>
                        <span>Testimonials</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.events.index') }}" data-section="events">
                        <i class="bi bi-calendar-event"></i>
                        <span>Events</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.chefs.index') }}" data-section="chefs">
                        <i class="bi bi-people"></i>
                        <span>Chefs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.gallery.index') }}" data-section="gallery">
                        <i class="bi bi-images"></i>
                        <span>Gallery</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.contact.index') }}" data-section="contact">
                        <i class="bi bi-envelope"></i>
                        <span>Contact Info</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.features.index') }}" data-section="features">
                        <i class="bi bi-stars"></i>
                        <span>Features</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.mainfeatures.index') }}" data-section="features">
                        <i class="bi bi-stars"></i>
                        <span>Main Features</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.bookings.index') }}" data-section="bookings">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Table Bookings</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </nav>
    