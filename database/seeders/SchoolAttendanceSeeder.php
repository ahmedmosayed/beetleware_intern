<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class SchoolAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $roles = \DB::table('roles')->pluck('id', 'name');
        $students = User::where('role_id', $roles['student'] ?? null)->get();

        foreach ($students as $student) {
            for ($i = 0; $i < 5; $i++) {
                $date = Carbon::now()->subDays(rand(0, 10))->toDateString();
                if (!Attendance::where('student_id', $student->id)->where('date', $date)->exists()) {
                    $checkIn = Carbon::parse($date.' '.(rand(7, 11)).':'.sprintf('%02d', rand(0,59)));
                    $status = $checkIn->format('H:i') > '09:00' ? 'late' : 'present';
                    $checkOut = (clone $checkIn)->addHours(3 + rand(0,4));

                    Attendance::create([
                        'student_id' => $student->id,
                        'date' => $date,
                        'check_in_at' => $checkIn,
                        'check_out_at' => $checkOut,
                        'status' => $status,
                    ]);
                }
            }
        }
    }
}
