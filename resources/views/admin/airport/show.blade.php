@extends('admin.layout.master')
@section('title', 'جزئیات فرودگاه')
@section('page-title', 'جزئیات فرودگاه: ' . $airport->name)

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="bi bi-geo-alt me-1"></i>اطلاعات فرودگاه</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.airports.edit', $airport) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>ویرایش
                </a>
                <a href="{{ route('admin.airports.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">کد یاتا (IATA)</small>
                        <span class="badge bg-dark font-monospace fs-6 mt-1">{{ $airport->iata_code }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">نام فرودگاه</small>
                        <strong class="fs-6">{{ $airport->name }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">شهر</small>
                        <strong class="fs-6">{{ $airport->city }}</strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">پروازهای خروجی (مبدا)</small>
                        <span class="badge bg-primary mt-1">{{ $airport->origin_flights_count }} پرواز</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">پروازهای ورودی (مقصد)</small>
                        <span class="badge bg-info text-dark mt-1">{{ $airport->destination_flights_count }} پرواز</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">ایجادکننده / تاریخ ثبت</small>
                        <span class="small">{{ $airport->creator?->full_name ?? 'سیستم' }} - {{ verta($airport->created_at)->format('Y/m/d H:i') }}</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded">
                        <small class="text-muted d-block">آخرین ویرایش</small>
                        <span class="small">{{ $airport->updater?->full_name ?? 'سیستم' }} - {{ verta($airport->updated_at)->format('Y/m/d H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
