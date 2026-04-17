<?php

namespace App\Repositories;

interface StudentRepositoryInterface {
    public function all();
    public function find($id);
    public function studentsByClass($classId);
    
    // THÊM DÒNG NÀY ĐỂ HẾT LỖI GẠCH ĐỎ
    public function registerSubject($studentId, $subjectId);
}