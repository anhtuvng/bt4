<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Các trường có thể gán dữ liệu hàng loạt.
     * Thêm 'username' và 'role' vào đây.
     */
    protected $fillable = [
        'name',
        'username', // Tài khoản đăng nhập
        'password',
        'role',     // Phân quyền (admin, giang_vien, sinh_vien)
        'email',
    ];

    /**
     * Các trường nên ẩn đi khi xuất dữ liệu (API/Serialization).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Ép kiểu dữ liệu cho các trường.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Tự động mã hóa mật khẩu khi lưu
        ];
    }

    /**
     * Một vài hàm bổ trợ kiểm tra quyền nhanh (Tùy chọn)
     * Giúp bạn viết code ở View/Controller gọn hơn.
     */
    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isGiangVien() {
        return $this->role === 'giang_vien';
    }

    public function isSinhVien() {
        return $this->role === 'sinh_vien';
    }
}