<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Import các class cần thiết
use App\Repositories\StudentRepositoryInterface;
use App\Repositories\StudentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Đăng ký Repository Pattern tại đây
        // Khi hệ thống gọi StudentRepositoryInterface, Laravel sẽ tự động cung cấp StudentRepository
        $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sử dụng Bootstrap 5 cho phân trang để đồng bộ với giao diện của bạn
        \Illuminate\Pagination\Paginator::useBootstrapFive();
    }
}