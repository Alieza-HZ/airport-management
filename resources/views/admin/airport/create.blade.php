@extends('admin.layout.master')
@section('title', 'افزودن فرودگاه')
@section('page-title', 'افزودن فرودگاه جدید')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.airports.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">کد یاتا (۳ حرف انگلیسی)</label>
                        <input type="text" name="iata_code" value="{{ old('iata_code') }}" class="form-control text-uppercase" maxlength="3" placeholder="مثلاً IKA" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">نام فرودگاه</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="فرودگاه بین‌المللی امام خمینی" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">شهر</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control" placeholder="تهران" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">ذخیره فرودگاه</button>
                    <a href="{{ route('admin.airports.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
