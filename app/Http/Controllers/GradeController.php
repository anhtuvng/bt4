<?php

namespace App\Http\Controllers;

use App\Models\{Grade, Student, Course};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class GradeController extends Controller
{
    /**
     * Hiển thị bảng điểm với bộ lọc và tìm kiếm
     */
    public function index(Request $request)
    {
        $grades = Grade::with(['student', 'course'])
            ->when($request->course_id, fn($q) => $q->where('course_id', $request->course_id))
            ->when($request->search, function($q) use ($request) {
                $q->whereHas('student', fn($sq) => 
                    $sq->where('ho_ten', 'like', "%{$request->search}%")
                       ->orWhere('ma_sv', 'like', "%{$request->search}%")
                );
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Sửa lỗi ten_mon thành ten_hp để khớp với Database
        $courses = Course::select('id', 'ten_hp')->orderBy('ten_hp')->get();
        $students = Student::select('id', 'ma_sv', 'ho_ten')->orderBy('ho_ten')->get();

        return view('grades.index', compact('grades', 'courses', 'students'));
    }

    /**
     * Lưu hoặc cập nhật điểm số chuyên nghiệp
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
            'diem_qua_trinh' => 'required|numeric|between:0,10',
            'diem_thi'       => 'required|numeric|between:0,10',
        ], [
            'student_id.required' => 'Vui lòng chọn sinh viên.',
            'course_id.required'  => 'Vui lòng chọn học phần.',
            'diem_qua_trinh.between' => 'Điểm phải nằm trong khoảng từ 0 đến 10.',
        ]);

        try {
            DB::beginTransaction();

            // Tính điểm tổng kết (30% quá trình, 70% thi)
            $validated['diem_tong_ket'] = round(($request->diem_qua_trinh * 0.3) + ($request->diem_thi * 0.7), 2);

            // Cập nhật nếu đã tồn tại bản ghi cho cặp SV - Môn học này, nếu chưa thì tạo mới
            Grade::updateOrCreate(
                ['student_id' => $request->student_id, 'course_id' => $request->course_id],
                $validated
            );

            DB::commit();
            return back()->with('success', 'Hệ thống đã cập nhật điểm thành công!');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Lỗi cập nhật điểm: " . $e->getMessage());
            return back()->with('error', 'Không thể lưu điểm, vui lòng kiểm tra lại dữ liệu.');
        }
    }

    /**
     * Thêm tính năng xóa bản ghi điểm
     */
    public function destroy(Grade $grade)
    {
        try {
            $grade->delete();
            return back()->with('success', 'Đã loại bỏ bản ghi điểm khỏi hệ thống.');
        } catch (Exception $e) {
            return back()->with('error', 'Lỗi thực thi: Không thể xóa dòng này.');
        }
    }
}