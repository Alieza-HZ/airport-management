{{-- resources/views/admin/airplane/edit.blade.php --}}
@extends('admin.layout.master')
@section('title', 'ویرایش هواپیما')
@section('page-title', 'ویرایش هواپیما: ' . $airplane->model)

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.airplanes.update', $airplane) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">ایرلاین مالک</label>
                        <select name="airline_id" class="form-select" required>
                            @foreach($airlines as $airline)
                                <option value="{{ $airline->id }}" @selected(old('airline_id', $airplane->airline_id) == $airline->id)>
                                    {{ $airline->name }} ({{ $airline->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">مدل هواپیما</label>
                        <input type="text" name="model" value="{{ old('model', $airplane->model) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">ظرفیت کل صندلی</label>
                        <input type="number" name="total_seats" value="{{ old('total_seats', $airplane->total_seats) }}" class="form-control" min="10" max="1000" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">بروزرسانی اطلاعات</button>
                    <a href="{{ route('admin.airplanes.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
