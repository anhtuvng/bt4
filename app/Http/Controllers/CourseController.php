<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class CourseController extends Controller
{
    /**
     * Danh sách học phần + Tìm kiếm thông minh + Phân trang
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $courses = Course::query()
            ->when($search, function ($query, $search) {
                return $query->where('ten_hp', 'like', "%{$search}%")
                             ->orWhere('ma_hp', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12) // Chia 12 để hiển thị đẹp trên layout Card (3 hoặc 4 cột)
            ->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    /**
     * Lưu học phần mới với Validation đa dạng
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ma_hp'      => 'required|string|max:20|unique:courses,ma_hp',
            'ten_hp'     => 'required|string|max:255',
            'so_tin_chi' => 'required|numeric|min:1|max:10',
            'hoc_ky'     => 'nullable|numeric|between:1,12',
            'loai_hp'    => 'nullable|in:Bắt buộc,Tự chọn',
        ], [
            'ma_hp.required'      => 'Mã học phần không được để trống.',
            'ma_hp.unique'        => 'Mã học phần này đã tồn tại.',
            'ten_hp.required'     => 'Tên học phần không được để trống.',
            'so_tin_chi.numeric'  => 'Số tín chỉ phải là con số.',
            'so_tin_chi.min'      => 'Số tín chỉ tối thiểu là 1.',
        ]);

        try {
            Course::create($validated);
            return redirect()->route('courses.index')
                ->with('success', 'Học phần "' . $request->ten_hp . '" đã được tạo thành công!');
        } catch (Exception $e) {
            Log::error("Lỗi khi thêm học phần: " . $e->getMessage());
            return back()->withInput()->with('error', 'Không thể tạo học phần, vui lòng kiểm tra lại.');
        }
    }

    /**
     * Sử dụng Route Model Binding (truyền thẳng Model vào tham số)
     */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Cập nhật thông tin học phần
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'ma_hp'      => 'required|string|max:20|unique:courses,ma_hp,' . $course->id,
            'ten_hp'     => 'required|string|max:255',
            'so_tin_chi' => 'required|numeric|min:1|max:10',
            'hoc_ky'     => 'nullable|numeric|between:1,12',
            'loai_hp'    => 'nullable|in:Bắt buộc,Tự chọn',
        ]);

        try {
            $course->update($validated);
            return redirect()->route('courses.index')
                ->with('success', 'Học phần ' . $course->ma_hp . ' đã được cập nhật.');
        } catch (Exception $e) {
            Log::error("Lỗi khi cập nhật học phần ID {$course->id}: " . $e->getMessage());
            return back()->withInput()->with('error', 'Cập nhật thất bại. Vui lòng thử lại.');
        }
    }

    /**
     * Xóa học phần
     */
    public function destroy(Course $course)
    {
        try {
            // Kiểm tra xem học phần này có đang chứa điểm của sinh viên không
            if ($course->grades()->exists()) {
                return back()->with('error', 'Không thể xóa học phần này vì đã có dữ liệu điểm liên quan!');
            }

            $course->delete();
            return redirect()->route('courses.index')
                ->with('success', 'Đã xóa học phần thành công.');
        } catch (Exception $e) {
            Log::error("Lỗi khi xóa học phần ID {$course->id}: " . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra khi xóa dữ liệu.');
        }
    }
}