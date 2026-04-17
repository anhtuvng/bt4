<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $table = 'courses';
    protected $fillable = [
        'ma_hp',     
        'ten_hp',     
        'so_tin_chi', 
        'hoc_ky',  
        'loai_hp', 
    ];
}