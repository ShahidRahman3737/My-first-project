@extends('master.master')

@section('content')
    <h2 class="text-center mb-3">✂️ درزی ریکارڈ سسٹم</h2>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Search --}}
    <form method="GET" action="{{ route('measurements.index') }}" class="mb-3">
        <label class="form-label">🔍 تلاش کریں (ID / نام / فون نمبر)</label>
        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
            placeholder="ایڈ یا نام یا فون نمبر درج کریں">
    </form>

    {{-- Show error of no Recorde Available from controller --}}
    @if (session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    {{-- Show validation errors (like phone already taken) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li> This will print: "یہ فون نمبر پہلے سے موجود ہے"
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add Form --}}
    <form method="POST" action="{{ route('measurements.store') }}" class="border p-3 mb-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">سیریل نمبر</label>
                <input name="serial_no" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">نام<span class="text text-danger">*</span></label>
                <input name="name" class="form-control" required>

            </div>
            <div class="col-md-4">
                <label class="form-label">فون نمبر<span class="text text-danger">*</span></label>
                <input name="phone" class="form-control">
            </div>

            <div class="col-md-3"><label class="form-label">قمیص لمبائی</label><input name="cloth_length"
                    class="form-control"></div>
            <div class="col-md-3"><label class="form-label">بازو</label><input name="sleeve" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">چھاتی</label><input name="chest" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">تیرا</label><input name="waist" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">گلہ</label><input name="hip" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">کمر</label><input name="shoulder" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">گھیرا</label><input name="bottom_width" class="form-control">
            </div>
            <div class="col-md-3"><label class="form-label">شلوار</label><input name="trouser" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">پائنچہ</label><input name="cuff" class="form-control"></div>

            <!-- ✅ New fields -->
            <div class="col-md-3"><label class="form-label">فرنٹ</label><input name="front" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">سائیڈ</label><input name="side" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">کلر/بین</label><input name="collar_band" class="form-control">
            </div>
            <div class="col-md-3"><label class="form-label">کف</label><input name="cuffs" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">شلوار (اضافی)</label><input name="shalwar_extra"
                    class="form-control"></div>
            <div class="col-md-3"><label class="form-label">پلیٹ</label><input name="plate" class="form-control"></div>

            <div class="col-12">
                <label class="form-label">پتہ<span class="text text-danger">*</span></label>
                <textarea name="notes" class="form-control"></textarea>
            </div>
        </div>
        <button class="btn btn-success mt-3" >محفوظ کریں</button>
    </form>

@endsection
