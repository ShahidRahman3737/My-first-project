@extends('master.master')
@section('content')
    <h2 class="text-center mb-3">✂️ ریکارڈ ایڈٹ کریں</h2>

    <form method="POST" action="{{ route('measurements.update', $measurement->id) }}" class="border p-3">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-4">
                <label for="serial_no" class="form-label">سیریل نمبر</label>
                <input id="serial_no" name="serial_no" value="{{ old('serial_no', $measurement->serial_no) }}"
                    class="form-control">
            </div>

            <div class="col-md-4">
                <label for="name" class="form-label">نام</label>
                <input id="name" name="name" value="{{ old('name', $measurement->name) }}" class="form-control"
                    required>
            </div>
            <div class="col-md-4">
                <label for="phone" class="form-label">فون نمبر</label>
                <input id="phone" name="phone" value="{{ old('phone', $measurement->phone) }}" class="form-control">
            </div>


            <div class="col-md-3">
                <label for="cloth_length" class="form-label">قمیص لمبائی</label>
                <input id="cloth_length" name="cloth_length" value="{{ old('cloth_length', $measurement->cloth_length) }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label for="sleeve" class="form-label">بازو</label>
                <input id="sleeve" name="sleeve" value="{{ old('sleeve', $measurement->sleeve) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="chest" class="form-label">چھاتی</label>
                <input id="chest" name="chest" value="{{ old('chest', $measurement->chest) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="waist" class="form-label">تیرا</label>
                <input id="waist" name="waist" value="{{ old('waist', $measurement->waist) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="hip" class="form-label">گلہ</label>
                <input id="hip" name="hip" value="{{ old('hip', $measurement->hip) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="shoulder" class="form-label">کمر</label>
                <input id="shoulder" name="shoulder" value="{{ old('shoulder', $measurement->shoulder) }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label for="bottom_width" class="form-label">گھیرا</label>
                <input id="bottom_width" name="bottom_width" value="{{ old('bottom_width', $measurement->bottom_width) }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label for="trouser" class="form-label">شلوار</label>
                <input id="trouser" name="trouser" value="{{ old('trouser', $measurement->trouser) }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label for="cuff" class="form-label">پائنچہ</label>
                <input id="cuff" name="cuff" value="{{ old('cuff', $measurement->cuff) }}" class="form-control">
            </div>

            <!-- ✅ new fields -->
            <div class="col-md-3">
                <label for="front" class="form-label">فرنٹ</label>
                <input id="front" name="front" value="{{ old('front', $measurement->front) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="side" class="form-label">سائیڈ</label>
                <input id="side" name="side" value="{{ old('side', $measurement->side) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="collar_band" class="form-label">کلر/بین</label>
                <input id="collar_band" name="collar_band" value="{{ old('collar_band', $measurement->collar_band) }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label for="cuffs" class="form-label">کف</label>
                <input id="cuffs" name="cuffs" value="{{ old('cuffs', $measurement->cuffs) }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label for="shalwar_extra" class="form-label">شلوار (اضافی)</label>
                <input id="shalwar_extra" name="shalwar_extra"
                    value="{{ old('shalwar_extra', $measurement->shalwar_extra) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="plate" class="form-label">پلیٹ</label>
                <input id="plate" name="plate" value="{{ old('plate', $measurement->plate) }}"
                    class="form-control">
            </div>
        </div>

        <div class="col-12">
            <label for="notes" class="form-label">پتہ</label>
            <textarea id="notes" name="notes" class="form-control">{{ old('notes', $measurement->notes) }}</textarea>
        </div>
        </div>

        <button class="btn btn-success mt-3">اپڈیٹ کریں</button>
        <a href="{{ route('measurements.index') }}" class="btn btn-secondary mt-3">واپس</a>
    </form>
@endsection
