@extends('admin.layout.master')
@section('title', 'مدیریت پروازها')
@section('page-title', 'لیست پروازها')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <form action="{{ route('admin.flights.index') }}" method="GET" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" style="width: 220px;" placeholder="شماره پرواز، مبدا یا مقصد...">
                <select name="status" class="form-select form-select-sm" style="width: 160px;">
                    <option value="">همه وضعیت‌ها</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" @selected($status !== null && $status !== '' && (int)$status === $st->value)>{{ $st->title() }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-primary btn-sm">فیلتر</button>
                @if($search || ($status !== null && $status !== ''))
                    <a href="{{ route('admin.flights.index') }}" class="btn btn-outline-secondary btn-sm">پاک کردن</a>
                @endif
            </form>
            <a href="{{ route('admin.flights.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>تعریف پرواز جدید
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                <tr>
                    <th>شماره پرواز</th>
                    <th>ایرلاین / هواپیما</th>
                    <th>مسیر (مبدا ➔ مقصد)</th>
                    <th>زمان حرکت (شمسی)</th>
                    <th>قیمت پایه</th>
                    <th>ظرفیت</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($flights as $flight)
                    <tr>
                        <td><span class="badge bg-dark font-monospace">{{ $flight->flight_number }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $flight->airline->name }}</div>
                            <small class="text-muted">{{ $flight->airplane->model }}</small>
                        </td>
                        <td>
                            <span class="fw-bold">{{ $flight->originAirport->city }} ({{ $flight->originAirport->iata_code }})</span>
                            <i class="bi bi-arrow-left mx-1 text-primary"></i>
                            <span class="fw-bold">{{ $flight->destinationAirport->city }} ({{ $flight->destinationAirport->iata_code }})</span>
                        </td>
                        <td class="small">{{ verta($flight->departure_time)->format('Y/m/d H:i') }}</td>
                        <td>{{ number_format($flight->base_price) }} <small class="text-muted">تومان</small></td>
                        <td>
                            <span class="badge {{ $flight->remaining_seats > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $flight->remaining_seats }} / {{ $flight->airplane->total_seats }}
                            </span>
                        </td>
                        <td><span class="badge bg-{{ $flight->status->badgeColor() }}">{{ $flight->status->title() }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.flights.show', $flight) }}" class="btn btn-info btn-sm text-white" title="مشاهده"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.flights.edit', $flight) }}" class="btn btn-warning btn-sm" title="ویرایش"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.flights.destroy', $flight) }}" method="POST" onsubmit="return confirm('آیا از حذف این پرواز مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="حذف"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">هیچ پروازی یافت نشد.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            {{ $flights->links() }}
        </div>
    </div>
@endsection
