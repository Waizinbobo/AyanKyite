// Enhanced Smart Sidebar Script

document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.sidebar');
    const links = sidebar.querySelectorAll('a');
    const current = window.location.pathname.split('/').pop();

    // Highlight active link
    links.forEach(link => {
        if (link.getAttribute('href') === current) {
            link.classList.add('active');
        }
        // Tooltips for collapsed sidebar
        const label = link.textContent.trim();
        link.setAttribute('title', label);
    });

    // Create overlay for mobile
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay fixed inset-0 bg-black bg-opacity-30 z-40 hidden';
    document.body.appendChild(overlay);

    // Create toggle button
    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'sidebar-toggle fixed top-4 left-4 z-50 bg-[#EF9B3B] text-white rounded-full p-2 shadow-lg md:hidden transition-transform duration-300';
    toggleBtn.innerHTML = '<span class="material-icons transition-transform duration-300">menu</span>';
    document.body.appendChild(toggleBtn);

    // Toggle sidebar on mobile
    function openSidebar() {
        sidebar.classList.add('sidebar-collapsed');
        overlay.classList.remove('hidden');
        toggleBtn.classList.add('toggle-active');
    }
    function closeSidebar() {
        sidebar.classList.remove('sidebar-collapsed');
        overlay.classList.add('hidden');
        toggleBtn.classList.remove('toggle-active');
    }
    toggleBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        if (!sidebar.classList.contains('sidebar-collapsed')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });
    overlay.addEventListener('click', closeSidebar);
    // Close sidebar when clicking a link (on mobile)
    links.forEach(link => {
        link.addEventListener('click', function () {
            if (window.innerWidth < 768) closeSidebar();
        });
    });
    // Close sidebar on resize if desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) closeSidebar();
    });
}); 