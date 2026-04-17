<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepository implements StudentRepositoryInterface {
    
    /**
     * Lấy tất cả sinh viên kèm theo thông tin lớp học (Bài 4 & 6)
     */
    public function all() {
        // Sử dụng 'with' để tránh lỗi N/A và tăng hiệu năng (Eager Loading)
        return Student::with('classroom')->get(); 
    }

    /**
     * Tìm sinh viên theo ID kèm theo danh sách môn học (Bài 7)
     */
    public function find($id) {
        // Load kèm subjects để fix lỗi "thiếu subject" trong API
        return Student::with('subjects')->findOrFail($id);
    }

    /**
     * Lấy danh sách sinh viên theo lớp (Bài 6)
     */
    public function studentsByClass($classId) {
        return Student::where('classroom_id', $classId)->get();
    }

    /**
     * Đăng ký môn học cho sinh viên (Bài 7)
     * Hàm này sẽ fix lỗi gạch chân đỏ ở dòng 43 trong Controller của bạn
     */
    public function registerSubject($studentId, $subjectId) {
        $student = Student::findOrFail($studentId);
        
        // syncWithoutDetaching giúp thêm môn học vào bảng pivot 'grades' 
        // mà không làm xóa các môn đã đăng ký trước đó
        return $student->subjects()->syncWithoutDetaching([$subjectId]);
    }
}