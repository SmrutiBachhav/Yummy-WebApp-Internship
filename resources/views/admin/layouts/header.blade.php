<!-- Top Header -->
        <div class="top-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button class="toggle-btn" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <h4 class="mb-0 ms-3">Admin Dashboard</h4>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary me-2">
                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'Admin' }}
                    </span>
                </div>
            </div>
        </div>