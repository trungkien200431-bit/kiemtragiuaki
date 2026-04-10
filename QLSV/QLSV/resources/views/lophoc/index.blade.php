@extends('layouts.app')

@section('title', 'Danh sách lớp học')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2>Danh sách lớp học ({{ $total }} lớp)</h2>
        <a href="{{ route('lophoc.create') }}" class="btn btn-success">+ Thêm lớp học</a>
    </div>

    @if(count($items) > 0)
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Sĩ số</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $index => $lop)
                <tr>
                    <td>{{ ($page - 1) * $perPage + $index + 1 }}</td>
                    <td>{{ $lop['ma_lop'] }}</td>
                    <td>{{ $lop['ten_lop'] }}</td>
                    <td>{{ $lop['si_so'] }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('lophoc.edit', $lop['id']) }}" class="btn btn-warning btn-sm">Sửa</a>
                            <form method="POST" action="{{ route('lophoc.destroy', $lop['id']) }}" onsubmit="return confirm('Bạn có chắc muốn xóa lớp này?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Phân trang --}}
        @if($totalPages > 1)
        <div class="pagination">
            @if($page > 1)
                <a href="{{ route('lophoc.index', ['page' => $page - 1]) }}">&laquo; Trước</a>
            @endif

            @for($i = 1; $i <= $totalPages; $i++)
                @if($i == $page)
                    <span class="active">{{ $i }}</span>
                @else
                    <a href="{{ route('lophoc.index', ['page' => $i]) }}">{{ $i }}</a>
                @endif
            @endfor

            @if($page < $totalPages)
                <a href="{{ route('lophoc.index', ['page' => $page + 1]) }}">Sau &raquo;</a>
            @endif
        </div>
        @endif
    @else
        <p class="text-center" style="color:#888; padding: 20px;">Chưa có lớp học nào. Hãy thêm lớp mới!</p>
    @endif
</div>
@endsection
