<?php

namespace App\Repositories\Eloquent;

use App\Models\Grade;
use App\Repositories\Contracts\GradeRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GradeRepository implements GradeRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Grade::query();

        if (!empty($filters['student_id'])) {
            $query->where('student_id', $filters['student_id']);
        }

        if (!empty($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        return $query->paginate($perPage);
    }

    public function find(int $id): ?Grade
    {
        return Grade::find($id);
    }

    public function create(array $data): Grade
    {
        return Grade::create($data);
    }

    public function update(int $id, array $data): ?Grade
    {
        $grade = $this->find($id);
        if (!$grade) return null;
        $grade->update($data);
        return $grade;
    }

    public function delete(int $id): bool
    {
        $grade = $this->find($id);
        if (!$grade) return false;
        return (bool) $grade->delete();
    }
}
