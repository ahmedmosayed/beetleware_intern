<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\EnrollmentStoreRequest;
use App\Http\Resources\EnrollmentResource;
use Illuminate\Http\Request;
use App\Services\EnrollmentService;

class EnrollmentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private EnrollmentService $enrollments)
    {
    }

    public function store(EnrollmentStoreRequest $request)
    {
        $data = $request->validated();

        try {
            $enrollment = $this->enrollments->assign($data['student_id'], $data['course_id']);
            return $this->success(new EnrollmentResource($enrollment->load(['student', 'course'])), 'Enrolled', 201);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), null, 422);
        }
    }

    public function destroy($id)
    {
        $ok = $this->enrollments->removeById((int) $id);
        return $this->success(null, $ok ? 'Removed' : 'Not found');
    }
}
