@extends('admin.layout.master')
@section('title', 'ویرایش ایرلاین')
@section('page-title', 'ویرایش ایرلاین: ' . $airline->name)

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.airlines.update', $airline) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">کد ایرلاین</label>
                        <input type="text" name="code" value="{{ old('code', $airline->code) }}" class="form-control text-uppercase" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">نام ایرلاین</label>
                        <input type="text" name="name" value="{{ old('name', $airline->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">تغییر لوگو (اختیاری)</label>
                        <input type="file" name="logo_file" class="form-control" accept="image/*">
                        @if($airline->logo_file)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $airline->logo_file) }}" alt="{{ $airline->name }}" style="height: 40px;">
                            </div>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">بروزرسانی اطلاعات</button>
                    <a href="{{ route('admin.airlines.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
