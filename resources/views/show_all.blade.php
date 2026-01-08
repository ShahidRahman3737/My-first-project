@extends('master.master')
@section('content')

{{-- Search --}}
    <form method="GET" action="{{ route('measurements.index') }}" class="mb-3">
        <label class="form-label">🔍 تلاش کریں (ID / نام / فون نمبر)</label>
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ایڈ یا نام یا فون نمبر درج کریں">
    </form>
       @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

{{-- Show Records --}}
<div class="card shadow-lg p-3 bg-white rounded">
    <h4 class="text-center mb-3">👕 ناپ کے ریکارڈز</h4>

    <table class="table table-hover table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>سیریل نمبر</th>
                <th>نام</th>
                <th>فون نمبر</th>
                <th>چھاتی</th>
                <th>کمر</th>
                <th>پاجامہ</th>
                <th>کالر</th>
                <th>کاروائی</th>
            </tr>
        </thead>
        <tbody>
            @forelse($measurements as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->serial_no ?? '—' }}</td>
                <td>{{ $m->name }}</td>
                <td>{{ $m->phone ?? '—' }}</td>
                <td>{{ $m->chest ?? '—' }}</td>
                <td>{{ $m->waist ?? '—' }}</td>
                <td>{{ $m->trouser ?? '—' }}</td>
                <td>{{ $m->collar_band ?? '—' }}</td>
                <td>
                    <a href="{{ route('measurements.edit', $m->id) }}" class="btn btn-sm btn-warning">
                        ✏️ ایڈٹ
                    </a>
                    <form method="POST" action="{{ route('measurements.destroy', $m->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('کیا آپ واقعی ڈیلیٹ کرنا چاہتے ہیں؟')">
                            🗑️ ڈیلیٹ
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center text-muted">کوئی ریکارڈ موجود نہیں</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ✅ Pagination --}}
    <div class="d-flex justify-content-center">
        {{ $measurements->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
