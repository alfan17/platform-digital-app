
// Sidebar Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarClose = document.getElementById('sidebarClose');
const overlay = document.getElementById('overlay');
const body = document.body;
const mainContent = document.querySelector('.main-content');

// Toggle sidebar
function toggleSidebar() {
    sidebar.classList.toggle('sidebar-hidden');
    overlay.classList.toggle('show');
    
    // Toggle body scroll lock on mobile
    if (window.innerWidth < 1024) {
        body.classList.toggle('sidebar-open');
    } else {
        // Desktop: adjust main content margin
        if (sidebar.classList.contains('sidebar-hidden')) {
            mainContent.style.marginLeft = '0';
            mainContent.style.width = '100%';
            mainContent.style.height = '100vh';
        } else {
            mainContent.style.marginLeft = '16rem';
            mainContent.style.width = 'calc(100% - 16rem)';
            mainContent.style.height = '100vh';
        }
    }
}

// Close sidebar
function closeSidebar() {
    sidebar.classList.add('sidebar-hidden');
    overlay.classList.remove('show');
    body.classList.remove('sidebar-open');
    
    // Reset main content on desktop
    if (window.innerWidth >= 1024) {
        mainContent.style.marginLeft = '16rem';
        mainContent.style.width = 'calc(100% - 16rem)';
        mainContent.style.height = '100vh';
    }
}

// Event listeners
if (sidebarToggle) {
    sidebarToggle.addEventListener('click', toggleSidebar);
}
if (sidebarClose) {
    sidebarClose.addEventListener('click', closeSidebar);
}
if (overlay) {
    overlay.addEventListener('click', closeSidebar);
}

// Handle window resize
window.addEventListener('resize', function() {
    if (window.innerWidth >= 1024) {
        // Desktop
        sidebar.classList.remove('sidebar-hidden');
        overlay.classList.remove('show');
        body.classList.remove('sidebar-open');
        mainContent.style.marginLeft = '16rem';
        mainContent.style.width = 'calc(100% - 16rem)';
        mainContent.style.height = '100vh';
    } else {
        // Mobile
        sidebar.classList.add('sidebar-hidden');
        overlay.classList.remove('show');
        body.classList.remove('sidebar-open');
        mainContent.style.marginLeft = '0';
        mainContent.style.width = '100%';
        mainContent.style.height = '100vh';
    }
});

// Initialize sidebar state based on screen size
if (window.innerWidth < 1024) {
    sidebar.classList.add('sidebar-hidden');
    mainContent.style.marginLeft = '0';
    mainContent.style.width = '100%';
    mainContent.style.height = '100vh';
} else {
    mainContent.style.marginLeft = '16rem';
    mainContent.style.width = 'calc(100% - 16rem)';
    mainContent.style.height = '100vh';
}
});