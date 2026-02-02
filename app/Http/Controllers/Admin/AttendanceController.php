<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\AdminAttendanceFilterRequest;
use App\Http\Resources\AttendanceResource;
use Illuminate\Http\Request;
use App\Services\AttendanceService;

class AttendanceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private AttendanceService $att)
    {
    }

    public function index(AdminAttendanceFilterRequest $request)
    {
        $filters = $request->validated();
        $list = $this->att->logs($filters, $request->input('per_page', 15));
        return $this->success(AttendanceResource::collection($list));
    }

    public function studentLogs($studentId, Request $request)
    {
        $list = $this->att->history((int) $studentId, $request->only(['date_from', 'date_to']), $request->input('per_page', 15));
        return $this->success(AttendanceResource::collection($list));
    }
}
