<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\StudentRepositoryInterface;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    protected $studentRepo;

    // Inject Repository vào qua Constructor
    public function __construct(StudentRepositoryInterface $studentRepo)
    {
        $this->studentRepo = $studentRepo;
    }

    // a) GET /students: Lấy danh sách sinh viên
    public function index()
    {
        $students = $this->studentRepo->all();
        return response()->json([
            'status' => 'success',
            'data' => $students
        ], 200);
    }

    // c) GET /students/{id}/subjects: Lấy môn học của 1 sinh viên
    public function getSubjects($id)
    {
        $student = $this->studentRepo->find($id);
        return response()->json([
            'status' => 'success',
            'student' => $student->ho_ten,
            'subjects' => $student->subjects // Đã khai báo quan hệ trong Model Student
        ], 200);
    }

    // d) POST /students/{id}/register-subject/{subject_id}
    public function registerSubject($id, $subjectId)
    {
        $result = $this->studentRepo->registerSubject($id, $subjectId);
        return response()->json([
            'status' => 'success',
            'message' => 'Đăng ký môn học thành công',
            'details' => $result
        ], 201);
    }
}