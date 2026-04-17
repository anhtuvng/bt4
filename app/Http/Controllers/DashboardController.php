<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Hiển thị trang Dashboard với các số liệu thống kê thực tế.
     */
    public function index()
    {
        // 1. Đếm tổng số sinh viên và học phần
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        
        // 2. Bài 4: Đếm số sinh viên theo từng lớp (Classroom withCount Students)
        $classStats = Classroom::withCount('students')->get();

        // 3. Bài 4: Thống kê tỉ lệ Đạt/Trượt dựa trên bảng 'grades' thực tế
        // Giả sử điểm tổng kết >= 4.0 là Đạt (theo quy chế tín chỉ)
        $totalGrades = DB::table('grades')->count();
        
        if ($totalGrades > 0) {
            $passCount = DB::table('grades')->where('diem_tong_ket', '>=', 4)->count();
            $dat = round(($passCount / $totalGrades) * 100, 1);
            $truot = 100 - $dat;
        } else {
            // Nếu chưa có dữ liệu điểm, để mặc định 0
            $dat = 0;
            $truot = 0;
        }

        // 4. Bài 4: Lấy danh sách sinh viên kèm số lượng môn đã đăng ký
        // Sử dụng Eager Loading withCount để tối ưu query
        $studentsWithCourseCount = Student::withCount('subjects')->take(5)->get();

        // 5. Trả về view dashboard cùng với dữ liệu
        return view('dashboard', compact(
            'totalStudents', 
            'totalCourses', 
            'dat', 
            'truot',
            'classStats',
            'studentsWithCourseCount'
        ));
    }
}