{{-- resources/views/front/auth/register.blade.php --}}
@extends('front.layout.master')
@section('title', 'ثبت‌نام مسافر')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-center mb-4">ثبت‌نام مسافر جدید</h5>
                    <form action="{{ route('auth.front.register.submit') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نام</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نام خانوادگی</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">کد ملی</label>
                                <input type="text" name="national_code" value="{{ old('national_code') }}" class="form-control" maxlength="10" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">شماره موبایل</label>
                                <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control" maxlength="11" placeholder="0912..." required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نام کاربری</label>
                                <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ایمیل (اختیاری)</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">رمز عبور</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تکرار رمز عبور</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">تکمیل ثبت‌نام</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
