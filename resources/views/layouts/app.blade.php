<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ASCL Fee Portal')</title>
    <link rel="stylesheet" href="{{ asset('css/ascl.css') }}">
</head>
<body>

{{-- ── Header ── --}}
<header class="site-header">
    <a href="{{ route('home') }}" class="header-brand">
        <img src="{{ asset('images/ascl-logo.png') }}" alt="ASCL Logo" class="header-logo">
        <div class="header-text">
            <span class="header-title">Aizawl Smart City</span>
            <span class="header-subtitle">Government of Mizoram &mdash; ASCL Fee Portal</span>
        </div>
    </a>
</header>

{{-- ── Nav ── --}}
<nav class="site-nav">

    {{-- Hamburger button (mobile only) --}}
    <button class="nav-hamburger" id="navHamburger" aria-label="Toggle menu">
        <span></span><span></span><span></span>
    </button>

    {{-- Nav links --}}
    <div class="nav-links" id="navLinks">
        <ul class="nav-main">
            <li><a href="{{ route('home') }}"              class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            {{-- <li><a href="{{ route('departments.index') }}" class="{{ request()->routeIs('departments*') ? 'active' : '' }}">Pay Fee</a></li> --}}

            {{-- Services dropdown --}}
            <li class="nav-dropdown {{ request()->routeIs('services*') || request()->routeIs('ofc') || request()->routeIs('cctv') ? 'active' : '' }}">
                <button class="nav-dropdown-btn" id="servicesDropBtn">
                    Services
                    <svg class="dropdown-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <ul class="nav-dropdown-menu">
                    <li><a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.index') ? 'active' : '' }}">All Services</a></li>
                    <li class="nav-dropdown-divider"></li>
                    <li><a href="{{ route('ofc') }}"  class="{{ request()->routeIs('ofc')  ? 'active' : '' }}">OFC Network</a></li>
                    <li><a href="{{ route('cctv') }}" class="{{ request()->routeIs('cctv') ? 'active' : '' }}">Surveillance / CCTV</a></li>
                </ul>
            </li>

            <li><a href="{{ route('about') }}"   class="{{ request()->routeIs('about')   ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>

        {{-- Social icons --}}
        <div class="nav-social">
            <a href="https://youtube.com/@AizawlSmartCity" target="_blank" rel="noopener" title="YouTube">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.75 15.5v-7l6.5 3.5-6.5 3.5z"/></svg>
            </a>
            <a href="https://facebook.com/aizawlsmartcity" target="_blank" rel="noopener" title="Facebook">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.41 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.95.93-1.95 1.88v2.27h3.32l-.53 3.5h-2.79V24C19.61 23.1 24 18.1 24 12.07z"/></svg>
            </a>
            <a href="https://instagram.com/aizawlsmartcity" target="_blank" rel="noopener" title="Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85 0 3.2-.01 3.58-.07 4.85-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.64.07-4.85.07-3.2 0-3.58-.01-4.85-.07-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12c0-3.2.01-3.58.07-4.85C2.38 3.86 3.9 2.31 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 0C8.74 0 8.33.01 7.05.07 2.7.27.27 2.7.07 7.05.01 8.33 0 8.74 0 12c0 3.26.01 3.67.07 4.95.2 4.36 2.62 6.78 6.98 6.98C8.33 23.99 8.74 24 12 24c3.26 0 3.67-.01 4.95-.07 4.35-.2 6.78-2.62 6.98-6.98.06-1.28.07-1.69.07-4.95 0-3.26-.01-3.67-.07-4.95C23.73 2.71 21.31.27 16.95.07 15.67.01 15.26 0 12 0zm0 5.84a6.16 6.16 0 1 0 0 12.32A6.16 6.16 0 0 0 12 5.84zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.85a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88z"/></svg>
            </a>
            <a href="https://aizawlsmartcity.com" target="_blank" rel="noopener" title="Official Website">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </a>
        </div>
    </div>

</nav>

{{-- ── Page content ── --}}
<main class="page-body">
    @yield('content')
</main>

{{-- ── Footer ── --}}
<footer class="site-footer">
    <div class="footer-grid">
        <div class="footer-col">
            <div class="footer-brand">Aizawl Smart City Ltd.</div>
            <p>Official fee payment portal for ASCL services and departments.</p>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Quick Links</div>
            <a href="{{ route('services.index') }}">Services</a>
            <a href="{{ route('departments.index') }}">Pay Fee</a>
            <a href="{{ route('ofc') }}">OFC Network</a>
            <a href="{{ route('cctv') }}">Surveillance</a>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Organisation</div>
            <a href="{{ route('about') }}">About ASCL</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Contact</div>
            <p>smartcityaizawl@gmail.com</p>
            <p>0389 2335554</p>
            <p>Aizawl, Mizoram — 796001</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} Aizawl Smart City Ltd. All rights reserved. &mdash; Government of Mizoram
    </div>
</footer>

<script>
// ── Hamburger ──
const hamburger = document.getElementById('navHamburger');
const navLinks  = document.getElementById('navLinks');

hamburger.addEventListener('click', function(e) {
    e.stopPropagation();
    navLinks.classList.toggle('open');
    hamburger.classList.toggle('open');
});

// ── Dropdown ──
document.querySelectorAll('.nav-dropdown-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        const li = this.closest('.nav-dropdown');
        const isOpen = li.classList.contains('open');
        // close all first
        document.querySelectorAll('.nav-dropdown.open').forEach(el => el.classList.remove('open'));
        if (!isOpen) li.classList.add('open');
    });
});

// ── Close everything on outside click ──
document.addEventListener('click', () => {
    document.querySelectorAll('.nav-dropdown.open').forEach(el => el.classList.remove('open'));
    navLinks.classList.remove('open');
    hamburger.classList.remove('open');
});
</script>

</body>
</html>