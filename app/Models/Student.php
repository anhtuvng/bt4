<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    
    protected $table = 'students';
    
    protected $fillable = [
        'ma_sv', 'ho_ten', 'nam_sinh', 'so_dt', 'email', 
        'dia_chi', 'que_quan', 'lop', 'nganh', 'khoa', 
        'ghi_chu', 'classroom_id'
    ];

    // --- Bài 3: Khai báo quan hệ Eloquent ---

    public function classroom()
    {
        // Đảm bảo đã có file Classroom.php trong thư mục Models
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function subjects()
    {
        // Sử dụng bảng 'grades' làm bảng trung gian (pivot)
        // Kết nối Student với Course (Học phần)
        return $this->belongsToMany(Course::class, 'grades', 'student_id', 'course_id')
                    ->withPivot(['diem_qua_trinh', 'diem_thi', 'diem_tong_ket'])
                    ->withTimestamps();
    }

    // --- Bài 5: Local Scope & Global Scope ---

    public function scopeActive($query)
    {
        return $query->whereNotNull('khoa');
    }

    protected static function booted()
    {
        static::addGlobalScope('orderByName', function ($builder) {
            $builder->orderBy('ho_ten', 'asc');
        });
    }
}