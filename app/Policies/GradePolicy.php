<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Grade;

class GradePolicy
{
    public function view(User $user, Grade $grade): bool
    {
        return $user->isAdmin() || $user->id === $grade->student_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Grade $grade): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Grade $grade): bool
    {
        return $user->isAdmin();
    }
}
