<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Grade;
use App\Models\Attendance;
use App\Policies\StudentPolicy;
use App\Policies\GradePolicy;
use App\Policies\AttendancePolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => StudentPolicy::class,
        Grade::class => GradePolicy::class,
        Attendance::class => AttendancePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
