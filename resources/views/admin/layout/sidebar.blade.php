<nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
    <div class="text-center border-bottom border-secondary pb-3 mb-3">
        <h5 class="fw-bold mb-0"><i class="bi bi-airplane-engines me-2"></i>مدیریت فرودگاه</h5>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i>داشبورد
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.airports.*') ? 'active' : '' }}" href="{{ route('admin.airports.index') }}">
                <i class="bi bi-geo-alt me-2"></i>فرودگاه‌ها
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.airlines.*') ? 'active' : '' }}" href="{{ route('admin.airlines.index') }}">
                <i class="bi bi-building me-2"></i>ایرلاین‌ها
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.airplanes.*') ? 'active' : '' }}" href="{{ route('admin.airplanes.index') }}">
                <i class="bi bi-airplane me-2"></i>هواپیماها
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.flights.*') ? 'active' : '' }}" href="{{ route('admin.flights.index') }}">
                <i class="bi bi-calendar2-week me-2"></i>پروازها
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="#">
                <i class="bi bi-ticket-perforated me-2"></i>رزروها
            </a>
        </li>
    </ul>
</nav>
