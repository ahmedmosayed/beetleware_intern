<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentRepository implements StudentRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $roles = \DB::table('roles')->pluck('id', 'name');
        $query = User::where('role_id', $roles['student'] ?? null);

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%'.$filters['search'].'%')
                    ->orWhere('email', 'like', '%'.$filters['search'].'%')
                    ->orWhere('phone', 'like', '%'.$filters['search'].'%');
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate($perPage);
    }

    public function find(int $id): ?User
    {
        $roles = \DB::table('roles')->pluck('id', 'name');
        return User::where('role_id', $roles['student'] ?? null)->withTrashed()->find($id);
    }

    public function create(array $data): User
    {
        $roles = \DB::table('roles')->pluck('id', 'name');
        $data['role_id'] = $roles['student'] ?? null;
        return User::create($data);
    }

    public function update(int $id, array $data): ?User
    {
        $user = $this->find($id);
        if (!$user) return null;
        $user->update($data);
        return $user;
    }

    public function delete(int $id): bool
    {
        $user = $this->find($id);
        if (!$user) return false;
        return (bool) $user->delete();
    }

    public function restore(int $id): ?User
    {
        $user = $this->find($id);
        if (!$user) return null;
        $user->restore();
        return $user;
    }
}
