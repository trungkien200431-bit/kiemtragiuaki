@extends('layouts.app')

@section('title', 'Thêm lớp học')

@section('content')
<div class="card" style="max-width: 600px; margin: 20px auto;">
    <h2>Thêm lớp học mới</h2>
    <form method="POST" action="{{ route('lophoc.store') }}">
        @csrf
        <label for="ma_lop">Mã lớp</label>
        <input type="text" id="ma_lop" name="ma_lop" value="{{ old('ma_lop') }}" required>

        <label for="ten_lop">Tên lớp</label>
        <input type="text" id="ten_lop" name="ten_lop" value="{{ old('ten_lop') }}" required>

        <label for="si_so">Sĩ số</label>
        <input type="number" id="si_so" name="si_so" value="{{ old('si_so') }}" min="1" required>

        <div style="margin-top: 12px;">
            <button type="submit" class="btn btn-success">Lưu</button>
            <a href="{{ route('lophoc.index') }}" class="btn btn-primary">Quay lại</a>
        </div>
    </form>
</div>
@endsection
