<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\StudentService;

class StudentServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Binding into Laravel Service Container
        $this->app->bind('studentService', function () {
            return new StudentService();
        });
    }

    public function boot()
    {
        // Code that should run AFTER all services are registered
    }
}
