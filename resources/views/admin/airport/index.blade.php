@extends('admin.layout.master')
@section('title', 'مدیریت فرودگاه‌ها')
@section('page-title', 'لیست فرودگاه‌ها')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <form action="{{ route('admin.airports.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="جستجوی نام، شهر یا کد یاتا...">
                <button type="submit" class="btn btn-outline-primary btn-sm">جستجو</button>
                @if($search)
                    <a href="{{ route('admin.airports.index') }}" class="btn btn-outline-secondary btn-sm">پاک کردن</a>
                @endif
            </form>
            <a href="{{ route('admin.airports.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>افزودن فرودگاه جدید
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>کد یاتا</th>
                    <th>نام فرودگاه</th>
                    <th>شهر</th>
                    <th>ثبت‌کننده</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($airports as $airport)
                    <tr>
                        <td>{{ $airports->firstItem() + $loop->index }}</td>
                        <td><span class="badge bg-dark font-monospace">{{ $airport->iata_code }}</span></td>
                        <td class="fw-semibold">{{ $airport->name }}</td>
                        <td>{{ $airport->city }}</td>
                        <td class="small text-muted">{{ $airport->creator?->full_name ?? 'سیستم' }}</td>
                        <td class="small text-muted">{{ verta($airport->created_at)->format('Y/m/d H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.airports.show', $airport) }}" class="btn btn-info btn-sm text-white" title="مشاهده">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.airports.edit', $airport) }}" class="btn btn-warning btn-sm" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.airports.destroy', $airport) }}" method="POST" onsubmit="return confirm('آیا از حذف این فرودگاه مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="حذف">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">هیچ فرودگاهی یافت نشد.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            {{ $airports->links() }}
        </div>
    </div>
@endsection
