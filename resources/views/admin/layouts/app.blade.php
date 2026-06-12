<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>@yield('title', 'ZENSOL-Admin Panel')</title>
<link rel="icon" type="image/x-icon" href="{{ asset('images/zonsol-logo.png') }}">
 
<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


<style>

    :root {
            --primary-color: #0d6efd;
            --secondary-color: #10b981;
            --light-bg: #f8f9fa;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

    body { background:#f8f9fa; }

    html, body {
    max-width: 100%;
    overflow-x: hidden;
    }

        .d-flex,
        main.flex-grow-1,
        .content-wrapper {
            max-width: 100%;
        /* overflow-x: hidden; */
    }
    
    .header-bar {
        background: #ffffff;
        padding: 10px 15px;
        position: sticky;
        top: 0;
        z-index: 1050; /* sidebar & other elements ke upar rahe */
        border-bottom: 1px solid #e5e5e5;
    }
   /* Logo container */
    .brand .logo {
        width: 36px;               /* proper size */
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 25px;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }

    /* SVG logo scaling */
    .brand .logo svg {
        width: 55%;
        height: 55%;
        fill: white;
    }

    /* Brand text alignment */
    .brand .brand-text {
        font-weight: 610;
        font-size: 1.3rem;
        line-height: 1.2;
        color: #1d293d;  /* matches theme */
    }

    /* Small text (Admin Panel) */
    .brand .brand-text small {
        font-weight: 500;
        color: #6c757d;  /* muted grey */
        font-size: 0.80rem; 
        display: block;
        margin-top: 2px;
        
    }
    .nav-link {
        color: #333;
        margin-top: 6px; 
        display: flex;
        align-items: center;
        gap: 5px;
        transition: 0.3s ease;
    }
    .nav-link i {
        margin-right: 10px; 
        font-size: 1.05rem;
    }

    .nav-link:hover {
        background-color: #f2f2f2; /* white grey */
        color: #000 !important;   /*  text dark */
        padding-left: 12px;
        border-radius: 6px;
    }

    /* ACTIVE */
    .nav-link.active {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: #fff !important;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        padding-left: 12px;
    }

    /* SIDEBAR BASE */
    .sidebar {
        width:240px;
        min-height:100vh;
        background:#fff;
        border-right:1px solid #eee;
        transition:all .3s ease-in-out;
        position:relative;
    }

    .sidebar-hidden {
        display:none !important;
    }

    .sidebar .nav-link { 
        color:#39414a; 
        padding:.65rem 1rem;
        border-radius:8px;
        font-size:15px;
    }
   .logout-btn {
    display: flex !important;
    align-items: center;
    justify-content: flex-start;
    gap: 12px;
    padding: 12px 16px !important;
    background: transparent !important;
    border: 1px solid #e0e0e0 !important;
    border-radius: 8px !important;
    color: #333 !important;
    cursor: pointer;
    font-size: 14px;
}

.logout-btn:hover {
    background: #f2f2f2 !important;
    border-color: #d0d0d0 !important;
}

.menu-icon {
    padding: 0.5rem;
    color: var(--bs-body-color);
    transition: 
        background-color 0.2s ease,
        color 0.2s ease;
}

.menu-icon:hover {
    background-color: rgba(var(--bs-primary-rgb), 0.12);
    color: var(--bs-primary);
    cursor: pointer;
}

/* Keyboard accessibility */
.menu-icon:focus-visible {
    outline: 2px solid rgba(var(--bs-primary-rgb), 0.4);
    outline-offset: 2px;
}

/* SIDEBAR STICKY ON DESKTOP */
@media (min-width: 992px) {
    .sidebar {
        position: fixed;      /* ✅ FIXED is best */
        top: 0;
        left: 0;
        width: 240px;
        height: 100vh;
       
        
        
    }
          /* push main content */
    main.flex-grow-1 {
        margin-left: 240px;
    }
    main.flex-grow-1.ml-0 {
        margin-left: 0 !important;
    }
    .sidebar-hidden {
        transform: translateX(-100%);
    }
}

@media (max-width: 991.98px) {
    .sidebar {
        position: fixed;
        left: -260px;
        
    }
    .sidebar.show {
        left: 0;
    }
    main.flex-grow-1.ml-0 {
    margin-left: 0 !important;
    }
}
  
/* ---------- MOBILE SIDEBAR (<992px) ---------- */
@media (max-width: 991.98px) {
        .sidebar {
            position:fixed;
            left:-260px;
            top:0;
            height:100vh;
            z-index:2000;
            transition: all 0.3s ease-in-out;
            overflow-y: auto;
            overflow-x: hidden;
             
        }
        .sidebar.show {
            left:0;
        }
        main.flex-grow-1 {
        margin-left: 0;
    }
}

    /* Close button only visible on mobile */
    .close-sidebar-btn {
        display:none;
        font-size:22px;
        background:none;
        border:none;
    }
@media (max-width: 991.98px) {
        .close-sidebar-btn {
            display:block;
            position:absolute;
            top:15px;
            right:15px;
            
            z-index:3000;
        }
}

    .toggle-btn {
        background:none;
        border:none;
        font-size:28px;
    }

    .avatar-circle {
        width:40px; height:40px; 
        border-radius:50%;
        display:flex; 
        align-items:center; 
        justify-content:center;
        color:#fff; 
        font-weight:700;
    }
</style>

@stack('styles')
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside id="sidebar" class="sidebar p-3">

        <button class="close-sidebar-btn" onclick="toggleSidebar()">
            <i class="bi bi-x-lg" ></i>
        </button>

       <div class="brand mb-4 d-flex align-items-center" style="gap:20px;">
       <div class="logo">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path  d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/>
        </svg>
    </div>

    <span class="brand-text">
        ZENSOL<br>
        <small class="text-muted">Admin Panel</small>
    </span>
</div>
  

    <nav class="nav flex-column">
    
    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" >
        <i class="bi bi-grid-1x2"></i> <span>Dasboard</span>
    </a>

      <a class="nav-link {{ request()->routeIs('admin.subscribers') ? 'active' : '' }}"  href="{{ route('admin.subscribers') }}">
      <i class="bi bi-people"></i><span> Subscribers</span>
    </a>
    
    <a class="nav-link {{ request()->routeIs('admin.contacts.index') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}" >
      <i class="bi bi-chat-dots"></i><span>Contacts</span>
    </a>
 
    <a class="nav-link {{ request()->routeIs('admin.home.index') ? 'active' : '' }}" href="{{ route('admin.home.index') }}" >
      <i class="bi bi-house-door"></i>  <span>Home</span>
    </a>

    <a class="nav-link {{ request()->routeIs('admin.services.index') ? 'active' : '' }}" href="{{ route('admin.services.index') }}" >
        <i class="bi bi-briefcase"></i><span>Services</span>
    </a>

    <a class="nav-link {{ request()->routeIs('seo-meta-tags.index') ? 'active' : '' }}" href="{{ route('seo-meta-tags.index') }}" >
        <i class="bi bi-code-slash"></i><span>Meta Tags</span>
    </a>

     <a class="nav-link {{ request()->routeIs('admin.blogs.index') ? 'active' : '' }}"  href="{{ url('admin/blogs') }}">
        <i class="bi bi-journal-text"></i><span>Blogs</span>
    </a>
     
     <a class="nav-link {{ request()->routeIs('faqs.index') ? 'active' : '' }}"  href="{{ route('faqs.index') }}">
        <i class="bi bi-question-circle"></i><span>FAQs</span>
    </a>
     
    </nav>
    

    </aside>

    <!-- MAIN CONTENT    <main class="flex-grow-1 p-4">     -->
    <main class="flex-grow-1">
 
    <div class="header-bar  d-flex align-items-center mb-3 " style="gap:1rem;">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list rounded menu-icon"></i>
        </button>
          
    <!-- USER DROPDOWN -->
<div class="dropdown ms-auto">
    <button class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false">

        <div class="avatar-circle bg-primary">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        <li class="px-3 py-2 fw-semibold text-muted small">
            {{ Auth::user()->name }}
        </li>
        <li><hr class="dropdown-divider"></li>

        <li>
            <form id="logoutForm" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>
  

    </div>

        <!-- Add padding here instead of main -->
    <div class="content-wrapper p-4">
        @yield('content')
    </div>

    </main>

</div>

<!-- FIXED JS -->
<script>
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const main = document.querySelector("main.flex-grow-1");

    // MOBILE (<992px)
    if (window.innerWidth < 992) {
        sidebar.classList.toggle("show");
        return;
    }

    // DESKTOP (>=992px)
   // sidebar.classList.toggle("sidebar-hidden");
  
        sidebar.classList.toggle("sidebar-hidden");
        main.classList.toggle("ml-0");  // toggle margin
    
    }
     
   

       // Active link toggle
    const links = document.querySelectorAll(".nav-link");
    links.forEach(link => {
      link.addEventListener("click", function () {
        links.forEach(l => l.classList.remove("active"));
        this.classList.add("active");
      });
    });

    document.addEventListener('DOMContentLoaded', function() {
    const logoutForm = document.getElementById('logoutForm');

    logoutForm.addEventListener('submit', function(e) {
        if(!confirm('Are you sure you want to logout?')) {
            e.preventDefault(); // Stop form submission
        }
    });
});

</script>

<!-- jQuery (Required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@stack('scripts')

</body>
</html>