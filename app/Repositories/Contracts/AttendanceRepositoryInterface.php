<?php

namespace App\Repositories\Contracts;

use App\Models\Attendance;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AttendanceRepositoryInterface
{
    public function findByStudentAndDate(int $studentId, string $date): ?Attendance;

    public function create(array $data): Attendance;

    public function update(int $id, array $data): ?Attendance;

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;
}
