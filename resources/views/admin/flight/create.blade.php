{{-- resources/views/admin/flight/create.blade.php --}}
@extends('admin.layout.master')
@section('title', 'تعریف پرواز جدید')
@section('page-title', 'تعریف پرواز جدید')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.flights.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">شماره پرواز</label>
                        <input type="text" name="flight_number" value="{{ old('flight_number') }}" class="form-control text-uppercase" placeholder="مثلاً IR-452" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">ایرلاین</label>
                        <select name="airline_id" class="form-select" required>
                            <option value="">انتخاب ایرلاین...</option>
                            @foreach($airlines as $airline)
                                <option value="{{ $airline->id }}" @selected(old('airline_id') == $airline->id)>{{ $airline->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">هواپیما</label>
                        <select name="airplane_id" class="form-select" required>
                            <option value="">انتخاب هواپیما...</option>
                            @foreach($airlines as $airline)
                                <optgroup label="{{ $airline->name }}">
                                    @foreach($airline->airplanes as $airplane)
                                        <option value="{{ $airplane->id }}" @selected(old('airplane_id') == $airplane->id)>
                                            {{ $airplane->model }} (ظرفیت: {{ $airplane->total_seats }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">فرودگاه مبدا</label>
                        <select name="origin_airport_id" class="form-select" required>
                            <option value="">انتخاب مبدا...</option>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" @selected(old('origin_airport_id') == $airport->id)>
                                    {{ $airport->city }} - {{ $airport->name }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">فرودگاه مقصد</label>
                        <select name="destination_airport_id" class="form-select" required>
                            <option value="">انتخاب مقصد...</option>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" @selected(old('destination_airport_id') == $airport->id)>
                                    {{ $airport->city }} - {{ $airport->name }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">زمان حرکت (شمسی)</label>
                        <div class="input-group" dir="ltr">
                            <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                            <input type="text" name="departure_time_jalali" value="{{ old('departure_time_jalali') }}" class="form-control jalali-datetime bg-white" placeholder="انتخاب تاریخ و ساعت" readonly required>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">زمان رسیدن (شمسی)</label>
                        <div class="input-group" dir="ltr">
                            <span class="input-group-text bg-light"><i class="bi bi-calendar-check"></i></span>
                            <input type="text" name="arrival_time_jalali" value="{{ old('arrival_time_jalali') }}" class="form-control jalali-datetime bg-white" placeholder="انتخاب تاریخ و ساعت" readonly required>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">قیمت پایه (تومان)</label>
                        <input type="number" name="base_price" value="{{ old('base_price') }}" class="form-control" min="100000" step="10000" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">وضعیت پرواز</label>
                        <select name="status" class="form-select" required>
                            @foreach($statuses as $st)
                                <option value="{{ $st->value }}" @selected((int)old('status', 0) === $st->value)>{{ $st->title() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">ثبت پرواز</button>
                    <a href="{{ route('admin.flights.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
