<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'course_id', 'diem_qua_trinh', 'diem_thi', 'diem_tong_ket'];

    // Quan hệ với Student
    public function student() {
        return $this->belongsTo(Student::class, 'student_id')->withDefault(['ho_ten' => 'N/A']);
    }

    // Quan hệ với Course
    public function course() {
        return $this->belongsTo(Course::class, 'course_id')->withDefault(['ten_mon' => 'N/A']);
    }

    // Accessor: Tự động format điểm khi gọi $grade->diem_thi_format
    public function getDiemThiAttribute($value) {
        return number_format($value, 1);
    }

    // Logic tính điểm nên nằm ở Model (Encapsulation)
    public static function calculateFinal($qt, $thi) {
        return round(($qt * 0.3) + ($thi * 0.7), 2);
    }
}