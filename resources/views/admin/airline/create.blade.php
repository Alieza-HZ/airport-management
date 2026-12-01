@extends('admin.layout.master')
@section('title', 'افزودن ایرلاین')
@section('page-title', 'افزودن ایرلاین جدید')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.airlines.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">کد ایرلاین</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="form-control text-uppercase" placeholder="مثلاً IR یا W5" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">نام ایرلاین</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="هواپیمایی ماهان" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">لوگو (اختیاری - حداکثر ۲ مگابایت)</label>
                        <input type="file" name="logo_file" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">ذخیره ایرلاین</button>
                    <a href="{{ route('admin.airlines.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
