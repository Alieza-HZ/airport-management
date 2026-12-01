{{-- resources/views/front/layout/header.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('front.index') }}">
            <i class="bi bi-airplane-fill me-1"></i>آسمان‌سفر
        </a>
        <div class="d-flex align-items-center gap-2">
            @auth
                <a href="{{ route('user.bookings.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-ticket-detailed me-1"></i>رزروهای من ({{ auth()->user()->full_name }})
                </a>
                <form action="{{ route('auth.front.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">خروج</button>
                </form>
            @else
                <a href="{{ route('auth.front.login') }}" class="btn btn-outline-light btn-sm">ورود</a>
                <a href="{{ route('auth.front.register') }}" class="btn btn-light btn-sm">ثبت‌نام</a>
            @endauth
        </div>
    </div>
</nav>
