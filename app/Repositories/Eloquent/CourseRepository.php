<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CourseRepository implements CourseRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Course::query();

        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%'.$filters['search'].'%')
                ->orWhere('code', 'like', '%'.$filters['search'].'%');
        }

        return $query->paginate($perPage);
    }

    public function find(int $id): ?Course
    {
        return Course::find($id);
    }

    public function create(array $data): Course
    {
        return Course::create($data);
    }

    public function update(int $id, array $data): ?Course
    {
        $course = $this->find($id);
        if (!$course) return null;
        $course->update($data);
        return $course;
    }

    public function delete(int $id): bool
    {
        $course = $this->find($id);
        if (!$course) return false;
        return (bool) $course->delete();
    }
}
