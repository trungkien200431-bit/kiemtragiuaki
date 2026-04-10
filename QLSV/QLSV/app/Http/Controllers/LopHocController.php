<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LopHocController extends Controller
{
    // Hiển thị danh sách lớp học (có phân trang thủ công)
    public function index(Request $request)
    {
        if (!session('user')) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập.');
        }

        $lopHocs = session('lophocs', []);
        $perPage = 5;
        $page = max(1, (int) $request->get('page', 1));
        $total = count($lopHocs);
        $totalPages = max(1, ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;
        $items = array_slice($lopHocs, $offset, $perPage);

        return view('lophoc.index', compact('items', 'page', 'totalPages', 'total', 'perPage'));
    }

    // Hiển thị form thêm lớp học
    public function create()
    {
        if (!session('user')) {
            return redirect()->route('login');
        }
        return view('lophoc.create');
    }

    // Xử lý thêm lớp học
    public function store(Request $request)
    {
        if (!session('user')) {
            return redirect()->route('login');
        }

        $request->validate([
            'ma_lop'   => 'required|string|max:20',
            'ten_lop'  => 'required|string|max:255',
            'si_so'    => 'required|integer|min:1',
        ], [
            'ma_lop.required'  => 'Vui lòng nhập mã lớp.',
            'ma_lop.max'       => 'Mã lớp không được vượt quá 20 ký tự.',
            'ten_lop.required' => 'Vui lòng nhập tên lớp.',
            'ten_lop.max'      => 'Tên lớp không được vượt quá 255 ký tự.',
            'si_so.required'   => 'Vui lòng nhập sĩ số.',
            'si_so.integer'    => 'Sĩ số phải là số nguyên.',
            'si_so.min'        => 'Sĩ số phải lớn hơn 0.',
        ]);

        $lopHocs = session('lophocs', []);

        // Kiểm tra mã lớp trùng
        foreach ($lopHocs as $lop) {
            if ($lop['ma_lop'] === $request->ma_lop) {
                return back()->withErrors(['ma_lop' => 'Mã lớp đã tồn tại.'])->withInput();
            }
        }

        $lopHocs[] = [
            'id'      => count($lopHocs) > 0 ? max(array_column($lopHocs, 'id')) + 1 : 1,
            'ma_lop'  => $request->ma_lop,
            'ten_lop' => $request->ten_lop,
            'si_so'   => $request->si_so,
        ];

        session(['lophocs' => $lopHocs]);

        return redirect()->route('lophoc.index')->with('success', 'Thêm lớp học thành công!');
    }

    // Hiển thị form sửa lớp học
    public function edit($id)
    {
        if (!session('user')) {
            return redirect()->route('login');
        }

        $lopHocs = session('lophocs', []);
        $lop = null;
        foreach ($lopHocs as $item) {
            if ($item['id'] == $id) {
                $lop = $item;
                break;
            }
        }

        if (!$lop) {
            return redirect()->route('lophoc.index')->with('error', 'Không tìm thấy lớp học.');
        }

        return view('lophoc.edit', compact('lop'));
    }

    // Xử lý cập nhật lớp học
    public function update(Request $request, $id)
    {
        if (!session('user')) {
            return redirect()->route('login');
        }

        $request->validate([
            'ma_lop'   => 'required|string|max:20',
            'ten_lop'  => 'required|string|max:255',
            'si_so'    => 'required|integer|min:1',
        ], [
            'ma_lop.required'  => 'Vui lòng nhập mã lớp.',
            'ma_lop.max'       => 'Mã lớp không được vượt quá 20 ký tự.',
            'ten_lop.required' => 'Vui lòng nhập tên lớp.',
            'ten_lop.max'      => 'Tên lớp không được vượt quá 255 ký tự.',
            'si_so.required'   => 'Vui lòng nhập sĩ số.',
            'si_so.integer'    => 'Sĩ số phải là số nguyên.',
            'si_so.min'        => 'Sĩ số phải lớn hơn 0.',
        ]);

        $lopHocs = session('lophocs', []);
        $found = false;

        foreach ($lopHocs as $index => $lop) {
            // Kiểm tra mã lớp trùng (trừ chính nó)
            if ($lop['ma_lop'] === $request->ma_lop && $lop['id'] != $id) {
                return back()->withErrors(['ma_lop' => 'Mã lớp đã tồn tại.'])->withInput();
            }
        }

        foreach ($lopHocs as $index => $lop) {
            if ($lop['id'] == $id) {
                $lopHocs[$index]['ma_lop']  = $request->ma_lop;
                $lopHocs[$index]['ten_lop'] = $request->ten_lop;
                $lopHocs[$index]['si_so']   = $request->si_so;
                $found = true;
                break;
            }
        }

        if (!$found) {
            return redirect()->route('lophoc.index')->with('error', 'Không tìm thấy lớp học.');
        }

        session(['lophocs' => $lopHocs]);

        return redirect()->route('lophoc.index')->with('success', 'Cập nhật lớp học thành công!');
    }

    // Xóa lớp học
    public function destroy($id)
    {
        if (!session('user')) {
            return redirect()->route('login');
        }

        $lopHocs = session('lophocs', []);
        $lopHocs = array_values(array_filter($lopHocs, fn($lop) => $lop['id'] != $id));
        session(['lophocs' => $lopHocs]);

        return redirect()->route('lophoc.index')->with('success', 'Xóa lớp học thành công!');
    }
}
