@extends('admin.layout.master')
@section('title', 'مدیریت هواپیماها')
@section('page-title', 'لیست ناوگان هواپیماها')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <form action="{{ route('admin.airplanes.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="جستجوی مدل هواپیما یا ایرلاین...">
                <button type="submit" class="btn btn-outline-primary btn-sm">جستجو</button>
                @if($search)
                    <a href="{{ route('admin.airplanes.index') }}" class="btn btn-outline-secondary btn-sm">پاک کردن</a>
                @endif
            </form>
            <a href="{{ route('admin.airplanes.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>افزودن هواپیمای جدید
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>ایرلاین</th>
                    <th>مدل هواپیما</th>
                    <th>ظرفیت صندلی</th>
                    <th>تعداد پروازها</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($airplanes as $airplane)
                    <tr>
                        <td>{{ $airplanes->firstItem() + $loop->index }}</td>
                        <td><span class="badge bg-primary">{{ $airplane->airline->name }}</span></td>
                        <td class="fw-semibold">{{ $airplane->model }}</td>
                        <td>{{ $airplane->total_seats }} نفر</td>
                        <td><span class="badge bg-info text-dark">{{ $airplane->flights_count }} پرواز</span></td>
                        <td class="small text-muted">{{ verta($airplane->created_at)->format('Y/m/d H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.airplanes.show', $airplane) }}" class="btn btn-info btn-sm text-white" title="مشاهده">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.airplanes.edit', $airplane) }}" class="btn btn-warning btn-sm" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.airplanes.destroy', $airplane) }}" method="POST" onsubmit="return confirm('آیا از حذف این هواپیما مطمئن هستید؟')">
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
                        <td colspan="7" class="text-center text-muted py-4">هیچ هواپیمایی یافت نشد.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            {{ $airplanes->links() }}
        </div>
    </div>
@endsection
