@extends('master.master')

@section('content')

    <h2 class="text-center mb-3">   🧵 کسٹمر ناپ کا ریکارڈ</h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    {{-- Add Form --}}
    <form  class="border p-3 mb-4">

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">سیریل نمبر</label>
                <input type="text" class="form-control" value="{{ $measurement->serial_no }}" readonly>
            </div>

              <div class="col-md-4">
                <label class="form-label">نام</label>
                <input type="text" class="form-control" value="{{ $measurement->name }}" readonly>
            </div>

           <div class="col-md-4">
                <label class="form-label">فون نمبر</label>
                <input type="text" class="form-control" value="{{ $measurement->phone }}" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label">قمیص لمبائی</label>
                <input class="form-control" value="{{ $measurement->cloth_length }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">بازو</label>
                <input class="form-control" value="{{ $measurement->sleeve }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">چھاتی</label>
                <input class="form-control" value="{{ $measurement->chest }}" readonly>
            </div>

           <div class="col-md-3">
                <label class="form-label">تیرا</label>
                <input class="form-control" value="{{ $measurement->waist }}" readonly>
            </div>

             <div class="col-md-3">
                <label class="form-label">گلہ</label>
                <input class="form-control" value="{{ $measurement->hip }}" readonly>
            </div>

           <div class="col-md-3">
                <label class="form-label">کمر</label>
                <input class="form-control" value="{{ $measurement->shoulder }}" readonly>
            </div>

              <div class="col-md-3">
                <label class="form-label">گھیرا</label>
                <input class="form-control" value="{{ $measurement->bottom_width }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">شلوار</label>
                <input class="form-control" value="{{ $measurement->trouser }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">پائنچہ</label>
                <input class="form-control" value="{{ $measurement->cuff }}" readonly>
            </div>

            <!-- ✅ New fields -->
            <div class="col-md-3">
                <label class="form-label">فرنٹ</label>
                <input class="form-control" value="{{ $measurement->front }}" readonly>
            </div>

           <div class="col-md-3">
                <label class="form-label">سائیڈ</label>
                <input class="form-control" value="{{ $measurement->side }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">کلر / بین</label>
                <input class="form-control" value="{{ $measurement->collar_band }}" readonly>
            </div>


           <div class="col-md-3">
                <label class="form-label">کف</label>
                <input class="form-control" value="{{ $measurement->cuffs }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">شلوار (اضافی)</label>
                <input class="form-control" value="{{ $measurement->shalwar_extra }}" readonly>
            </div>


            <div class="col-md-3">
                <label class="form-label">پلیٹ</label>
                <input class="form-control" value="{{ $measurement->plate }}" readonly>
            </div>

              <div class="col-12">
                <label class="form-label">پتہ</label>
                <textarea class="form-control" rows="2" readonly>{{ $measurement->notes }}</textarea>
            </div>
        </div>
<button type="button" id="printBtn" class="btn btn-secondary">Print</button>



    </form>
  <div class="card-footer text-center">
        <a href="{{ route('measurements.index') }}" class="btn btn-secondary">
            🔙 واپس جائیں
        </a>
    </div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {
    $('#printBtn').click(function () {
        window.print();
    });
});
</script>
@endsection
