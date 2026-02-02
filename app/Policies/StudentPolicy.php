<?php

namespace App\Policies;

use App\Models\User;

class StudentPolicy
{
    public function view(User $user, User $student): bool
    {
        return $user->isAdmin() || $user->id === $student->id;
    }

    public function update(User $user, User $student): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $student): bool
    {
        return $user->isAdmin();
    }
}
