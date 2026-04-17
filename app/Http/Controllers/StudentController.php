<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class StudentController extends Controller
{
    /**
     * Danh sách sinh viên + Tìm kiếm đa năng + Phân trang
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::query()
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('ho_ten', 'like', "%{$search}%")
                      ->orWhere('ma_sv', 'like', "%{$search}%")
                      ->orWhere('lop', 'like', "%{$search}%")
                      ->orWhere('khoa', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12) // 12 bản ghi phù hợp với layout Card 3-4 cột
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    /**
     * Lưu sinh viên mới với Validation chặt chẽ
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ma_sv'     => 'required|string|max:20|unique:students,ma_sv',
            'ho_ten'    => 'required|string|min:2|max:100',
            'email'     => 'nullable|email|unique:students,email',
            'phone'     => 'nullable|numeric|digits_between:10,11',
            'lop'       => 'required|string',
            'khoa'      => 'required|string',
            'ngay_sinh' => 'nullable|date',
            'gioi_tinh' => 'nullable|in:Nam,Nữ,Khác',
        ], [
            'ma_sv.required' => 'Mã sinh viên là bắt buộc.',
            'ma_sv.unique'   => 'Mã sinh viên này đã tồn tại trên hệ thống.',
            'ho_ten.required' => 'Vui lòng nhập họ và tên sinh viên.',
            'email.email'    => 'Định dạng email không hợp lệ.',
            'phone.numeric'  => 'Số điện thoại chỉ được chứa chữ số.',
        ]);

        try {
            Student::create($validated);
            return redirect()->route('students.index')
                ->with('success', 'Học viên ' . $request->ho_ten . ' đã được thêm thành công!');
        } catch (Exception $e) {
            Log::error("Lỗi thêm sinh viên: " . $e->getMessage());
            return back()->withInput()->with('error', 'Có lỗi xảy ra, vui lòng thử lại sau.');
        }
    }

    /**
     * Sử dụng Route Model Binding để code gọn hơn
     */
    public function edit(Student $student) 
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Cập nhật thông tin sinh viên
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'ma_sv'     => 'required|string|max:20|unique:students,ma_sv,' . $student->id,
            'ho_ten'    => 'required|string|min:2|max:100',
            'email'     => 'nullable|email|unique:students,email,' . $student->id,
            'phone'     => 'nullable|numeric|digits_between:10,11',
            'lop'       => 'required|string',
            'khoa'      => 'required|string',
        ]);

        try {
            $student->update($validated);
            return redirect()->route('students.index')
                ->with('success', 'Cập nhật thông tin sinh viên ' . $student->ma_sv . ' thành công!');
        } catch (Exception $e) {
            Log::error("Lỗi cập nhật sinh viên ID {$student->id}: " . $e->getMessage());
            return back()->withInput()->with('error', 'Không thể cập nhật thông tin lúc này.');
        }
    }

    /**
     * Xóa sinh viên
     */
    public function destroy(Student $student)
    {
        try {
            $student->delete();
            return redirect()->route('students.index')
                ->with('success', 'Dữ liệu sinh viên đã được loại bỏ khỏi hệ thống.');
        } catch (Exception $e) {
            Log::error("Lỗi xóa sinh viên ID {$student->id}: " . $e->getMessage());
            return back()->with('error', 'Không thể xóa sinh viên này do có ràng buộc dữ liệu.');
        }
    }
}