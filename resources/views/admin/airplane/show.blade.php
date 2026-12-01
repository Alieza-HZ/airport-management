@extends('admin.layout.master')
@section('title', 'جزئیات هواپیما')
@section('page-title', 'جزئیات هواپیما: ' . $airplane->model)

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="bi bi-airplane me-1"></i>مشخصات هواپیما</span>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.airplanes.edit', $airplane) }}" class="btn btn-warning btn-sm">ویرایش</a>
                <a href="{{ route('admin.airplanes.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><div class="p-3 bg-light rounded"><small class="text-muted d-block">ایرلاین مالک</small><strong>{{ $airplane->airline->name }}</strong></div></div>
                <div class="col-md-4"><div class="p-3 bg-light rounded"><small class="text-muted d-block">مدل هواپیما</small><strong>{{ $airplane->model }}</strong></div></div>
                <div class="col-md-4"><div class="p-3 bg-light rounded"><small class="text-muted d-block">ظرفیت کل صندلی</small><strong>{{ $airplane->total_seats }} نفر</strong></div></div>
            </div>
        </div>
    </div>
@endsection
