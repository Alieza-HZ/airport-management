@extends('admin.layout.master')
@section('title', 'مدیریت ایرلاین‌ها')
@section('page-title', 'لیست ایرلاین‌ها')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <form action="{{ route('admin.airlines.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="جستجوی نام یا کد ایرلاین...">
                <button type="submit" class="btn btn-outline-primary btn-sm">جستجو</button>
                @if($search)
                    <a href="{{ route('admin.airlines.index') }}" class="btn btn-outline-secondary btn-sm">پاک کردن</a>
                @endif
            </form>
            <a href="{{ route('admin.airlines.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>افزودن ایرلاین جدید
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>لوگو</th>
                    <th>کد</th>
                    <th>نام ایرلاین</th>
                    <th>تعداد هواپیما</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($airlines as $airline)
                    <tr>
                        <td>{{ $airlines->firstItem() + $loop->index }}</td>
                        <td>
                            @if($airline->logo_file)
                                <img src="{{ asset('storage/' . $airline->logo_file) }}" alt="{{ $airline->name }}" class="rounded" style="width: 45px; height: 45px; object-fit: contain;">
                            @else
                                <span class="badge bg-light text-secondary border">بدون لوگو</span>
                            @endif
                        </td>
                        <td><span class="badge bg-primary font-monospace">{{ $airline->code }}</span></td>
                        <td class="fw-semibold">{{ $airline->name }}</td>
                        <td><span class="badge bg-info text-dark">{{ $airline->airplanes_count }} فروند</span></td>
                        <td class="small text-muted">{{ verta($airline->created_at)->format('Y/m/d H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.airlines.show', $airline) }}" class="btn btn-info btn-sm text-white" title="مشاهده">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.airlines.edit', $airline) }}" class="btn btn-warning btn-sm" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.airlines.destroy', $airline) }}" method="POST" onsubmit="return confirm('آیا از حذف این ایرلاین مطمئن هستید؟')">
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
                        <td colspan="7" class="text-center text-muted py-4">هیچ ایرلاینی یافت نشد.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            {{ $airlines->links() }}
        </div>
    </div>
@endsection
