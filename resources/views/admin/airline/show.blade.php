@extends('admin.layout.master')
@section('title', 'جزئیات ایرلاین')
@section('page-title', 'جزئیات ایرلاین: ' . $airline->name)

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="bi bi-building me-1"></i>اطلاعات شرکت هواپیمایی</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.airlines.edit', $airline) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>ویرایش
                </a>
                <a href="{{ route('admin.airlines.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-2 text-center">
                    @if($airline->logo_file)
                        <img src="{{ asset('storage/' . $airline->logo_file) }}" alt="{{ $airline->name }}" class="img-fluid rounded border p-2" style="max-height: 90px;">
                    @else
                        <div class="p-3 bg-light rounded text-muted small">بدون لوگو</div>
                    @endif
                </div>
                <div class="col-md-10">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">کد ایرلاین</small>
                                <span class="badge bg-primary font-monospace fs-6 mt-1">{{ $airline->code }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">نام ایرلاین</small>
                                <strong>{{ $airline->name }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">تعداد کل پروازها</small>
                                <span class="badge bg-success mt-1">{{ $airline->flights_count }} پرواز</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">ثبت‌کننده / تاریخ ثبت</small>
                                <span class="small">{{ $airline->creator?->full_name ?? 'سیستم' }} ({{ verta($airline->created_at)->format('Y/m/d H:i') }})</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">آخرین ویرایش</small>
                                <span class="small">{{ $airline->updater?->full_name ?? 'سیستم' }} ({{ verta($airline->updated_at)->format('Y/m/d H:i') }})</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-airplane me-1"></i>ناوگان هواپیماهای این ایرلاین ({{ $airline->airplanes->count() }} فروند)</h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>مدل هواپیما</th>
                    <th>ظرفیت کل صندلی</th>
                    <th>تاریخ ثبت</th>
                </tr>
                </thead>
                <tbody>
                @forelse($airline->airplanes as $airplane)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $airplane->model }}</td>
                        <td>{{ $airplane->total_seats }} نفر</td>
                        <td class="small text-muted">{{ verta($airplane->created_at)->format('Y/m/d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">هنوز هواپیمایی برای این ایرلاین ثبت نشده است.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
