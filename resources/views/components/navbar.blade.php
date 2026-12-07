<nav class="navbar">
    <div class="container nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
        <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'active' : '' }}">Services</a>
        <a href="{{ route('tickets.create') }}" class="{{ request()->routeIs('tickets.create') ? 'active' : '' }}">Request Repair</a>
        <a href="{{ route('tickets.track') }}" class="{{ request()->routeIs('tickets.track', 'tickets.show') ? 'active' : '' }}">Track Repair</a>
        <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact Us</a>
        <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
    </div>
</nav>
