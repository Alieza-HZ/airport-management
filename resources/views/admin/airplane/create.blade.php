{{-- resources/views/admin/airplane/create.blade.php --}}
@extends('admin.layout.master')
@section('title', 'افزودن هواپیما')
@section('page-title', 'افزودن هواپیمای جدید')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.airplanes.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">ایرلاین مالک</label>
                        <select name="airline_id" class="form-select" required>
                            <option value="">انتخاب کنید...</option>
                            @foreach($airlines as $airline)
                                <option value="{{ $airline->id }}" @selected(old('airline_id') == $airline->id)>
                                    {{ $airline->name }} ({{ $airline->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">مدل هواپیما</label>
                        <input type="text" name="model" value="{{ old('model') }}" class="form-control" placeholder="مثلاً Airbus A320" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">ظرفیت کل صندلی</label>
                        <input type="number" name="total_seats" value="{{ old('total_seats') }}" class="form-control" min="10" max="1000" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">ذخیره هواپیما</button>
                    <a href="{{ route('admin.airplanes.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
