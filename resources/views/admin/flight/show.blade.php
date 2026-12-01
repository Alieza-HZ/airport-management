@extends('admin.layout.master')
@section('title', 'جزئیات پرواز')
@section('page-title', 'جزئیات پرواز: ' . $flight->flight_number)

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="bi bi-calendar2-week me-1"></i>اطلاعات پرواز</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.flights.edit', $flight) }}" class="btn btn-warning btn-sm">ویرایش</a>
                <a href="{{ route('admin.flights.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">شماره پرواز</small><strong>{{ $flight->flight_number }}</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">ایرلاین / هواپیما</small><strong>{{ $flight->airline->name }} ({{ $flight->airplane->model }})</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">مبدا</small><strong>{{ $flight->originAirport->city }} ({{ $flight->originAirport->iata_code }})</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">مقصد</small><strong>{{ $flight->destinationAirport->city }} ({{ $flight->destinationAirport->iata_code }})</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">زمان حرکت</small><strong>{{ verta($flight->departure_time)->format('Y/m/d H:i') }}</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">زمان رسیدن</small><strong>{{ verta($flight->arrival_time)->format('Y/m/d H:i') }}</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">ظرفیت باقی‌مانده</small><strong>{{ $flight->remaining_seats }} از {{ $flight->airplane->total_seats }}</strong></div></div>
                <div class="col-md-3"><div class="p-3 bg-light rounded"><small class="text-muted d-block">وضعیت</small><span class="badge bg-{{ $flight->status->badgeColor() }}">{{ $flight->status->title() }}</span></div></div>
            </div>
        </div>
    </div>
@endsection
