<header class="d-flex justify-content-between align-items-center bg-white p-3 rounded shadow-sm mb-4">
    <div>
        <h5 class="mb-0 fw-bold">@yield('page-title', 'داشبورد مدیریت')</h5>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="text-muted small"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->full_name }}</span>
        <form action="{{ route('auth.admin.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>خروج
            </button>
        </form>
    </div>
</header>
