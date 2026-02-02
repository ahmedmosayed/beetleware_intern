<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Services\AttendanceService;

class AttendanceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private AttendanceService $attendance)
    {
    }

    public function checkIn(Request $request)
    {
        try {
            $att = $this->attendance->checkIn($request->user()->id);
            return $this->success($att, 'Checked in');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), null, 422);
        }
    }

    public function checkOut(Request $request)
    {
        try {
            $att = $this->attendance->checkOut($request->user()->id);
            return $this->success($att, 'Checked out');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), null, 422);
        }
    }

    public function history(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to']);
        $list = $this->attendance->history($request->user()->id, $filters, $request->input('per_page', 15));
        return $this->success(\App\Http\Resources\AttendanceResource::collection($list));
    }
}
