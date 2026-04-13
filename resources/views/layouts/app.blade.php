<!DOCTYPE html>
<html>
<head>
    <title>ClaverHRIS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Bootstrap Icons -->
    <link href="{{ asset('assets/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    
</head>

<body>

@include('layouts.navbar')
@include('layouts.sidebar')

<div id="content">

 @include('components.breadcrumb')
    @yield('content')
</div>
<div id="overlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebar() {
    let sidebar = document.getElementById('sidebar');
    let content = document.getElementById('content');

    // Desktop toggle
    if (window.innerWidth > 768) {
        sidebar.classList.toggle('hide');
        content.classList.toggle('full');
    } else {
        sidebar.classList.toggle('show');
        document.getElementById('overlay').classList.toggle('active');
    }
}

// 👉 NEW: expand sidebar when clicking menu in mini mode
function expandSidebarAndToggle(menuId) {
    let sidebar = document.getElementById('sidebar');

    if (sidebar.classList.contains('hide')) {
        // Expand sidebar first
        sidebar.classList.remove('hide');
        document.getElementById('content').classList.remove('full');

        // Wait animation then open submenu
        setTimeout(() => {
            let menu = new bootstrap.Collapse(document.getElementById(menuId));
            menu.show();
        }, 300);

    } else {
        // Normal toggle
        let menu = new bootstrap.Collapse(document.getElementById(menuId));
        menu.toggle();
    }
}
</script>
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>