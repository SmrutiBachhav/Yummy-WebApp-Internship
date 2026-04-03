
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const navLinks = document.querySelectorAll('#sidebar .nav-link');
    const contentSections = document.querySelectorAll('.content-section');
    
    // Toggle Sidebar
    sidebarToggle.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        } else {
            sidebar.classList.toggle('hidden');
            mainContent.classList.toggle('expanded');
        }
    });
    
    // Close sidebar when clicking overlay (mobile)
    sidebarOverlay.addEventListener('click', function() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    });
    
    // Navigation between sections
    // navLinks.forEach(link => {
    //     link.addEventListener('click', function(e) {
    //         e.preventDefault();
            
    //         // Remove active class from all links
    //         navLinks.forEach(l => l.classList.remove('active'));
            
    //         // Add active class to clicked link
    //         this.classList.add('active');
            
    //         // Hide all content sections
    //         contentSections.forEach(section => {
    //             section.style.display = 'none';
    //         });
            
    //         // Show selected section
    //         const sectionId = this.getAttribute('data-section') + '-section';
    //         const selectedSection = document.getElementById(sectionId);
    //         if (selectedSection) {
    //             selectedSection.style.display = 'block';
    //         }
            
    //         // Close sidebar on mobile after selection
    //         if (window.innerWidth <= 768) {
    //             sidebar.classList.remove('show');
    //             sidebarOverlay.classList.remove('show');
    //         }
    //     });
    // });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    });
    
    // Initialize sidebar state based on screen size
    if (window.innerWidth <= 768) {
        sidebar.classList.remove('show');
        mainContent.classList.remove('expanded');
    }
});
