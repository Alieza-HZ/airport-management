@extends('admin.layout.master')
@section('title', 'ویرایش فرودگاه')
@section('page-title', 'ویرایش فرودگاه: ' . $airport->name)

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.airports.update', $airport) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">کد یاتا (۳ حرف انگلیسی)</label>
                        <input type="text" name="iata_code" value="{{ old('iata_code', $airport->iata_code) }}" class="form-control text-uppercase" maxlength="3" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">نام فرودگاه</label>
                        <input type="text" name="name" value="{{ old('name', $airport->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">شهر</label>
                        <input type="text" name="city" value="{{ old('city', $airport->city) }}" class="form-control" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">بروزرسانی اطلاعات</button>
                    <a href="{{ route('admin.airports.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
