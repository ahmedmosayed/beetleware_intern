<?php

namespace App\Services;

use App\Repositories\Contracts\AttendanceRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AttendanceService
{
    public function __construct(
        private AttendanceRepositoryInterface $attendance,
        private StudentRepositoryInterface $students
    ) {
    }

    public function checkIn(int $studentId, ?Carbon $at = null): Attendance
    {
        $student = $this->students->find($studentId);
        if (!$student) {
            throw new \InvalidArgumentException('Student not found');
        }

        $date = ($at ?? Carbon::now())->toDateString();

        // one check-in per day
        $existing = $this->attendance->findByStudentAndDate($studentId, $date);
        if ($existing && $existing->check_in_at) {
            throw new \DomainException('Already checked-in for today');
        }

        $checkInAt = $at ?? Carbon::now();
        $status = 'present';

        if ($checkInAt->format('H:i') > '09:00') {
            $status = 'late';
        }

        if ($existing) {
            return $this->attendance->update($existing->id, ['check_in_at' => $checkInAt, 'status' => $status]);
        }

        return $this->attendance->create([
            'student_id' => $studentId,
            'date' => $date,
            'check_in_at' => $checkInAt,
            'status' => $status,
        ]);
    }

    public function checkOut(int $studentId, ?Carbon $at = null): Attendance
    {
        $student = $this->students->find($studentId);
        if (!$student) {
            throw new \InvalidArgumentException('Student not found');
        }

        $date = ($at ?? Carbon::now())->toDateString();

        $existing = $this->attendance->findByStudentAndDate($studentId, $date);
        if (!$existing || !$existing->check_in_at) {
            throw new \DomainException('Check-in required before check-out');
        }

        if ($existing->check_out_at) {
            throw new \DomainException('Already checked-out for today');
        }

        $checkOutAt = $at ?? Carbon::now();

        // check-out must be same day
        if ($checkOutAt->toDateString() !== $date) {
            throw new \DomainException('Check-out must be on the same day');
        }

        return $this->attendance->update($existing->id, ['check_out_at' => $checkOutAt]);
    }

    public function history(int $studentId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['student_id'] = $studentId;
        return $this->attendance->paginate($filters, $perPage);
    }

    public function logs(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->attendance->paginate($filters, $perPage);
    }
}
