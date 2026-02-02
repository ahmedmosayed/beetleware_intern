<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;

class AttendancePolicy
{
    public function view(User $user, Attendance $attendance): bool
    {
        return $user->isAdmin() || $user->id === $attendance->student_id;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user, int $studentId): bool
    {
        // Students can create (check-in) only for themselves
        return $user->isStudent() && $user->id === $studentId;
    }

    public function update(User $user, Attendance $attendance): bool
    {
        // check-out happens via service; allow student for own record or admin
        return $user->isAdmin() || $user->id === $attendance->student_id;
    }
}
