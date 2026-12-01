@extends('admin.layout.master')
@section('title', 'داشبورد')
@section('page-title', 'داشبورد مدیریت سامانه')
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5>خوش آمدید {{ auth()->user()->full_name }}!</h5>
            <p class="text-muted mb-0">زیرساخت پنل مدیریت با موفقیت راه‌اندازی شد.</p>
        </div>
    </div>
@endsection
