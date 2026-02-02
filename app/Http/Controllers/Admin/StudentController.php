<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Http\Requests\StudentStoreRequest;
use App\Http\Requests\StudentUpdateRequest;
use App\Http\Resources\StudentResource;
use App\Services\StudentService;

class StudentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private StudentService $students)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $list = $this->students->list($filters, $request->input('per_page', 15));
        return $this->success(StudentResource::collection($list));
    }

    public function show($id)
    {
        $student = $this->students->find((int) $id);
        if (!$student) return $this->error('Not found', null, 404);
        return $this->success(new StudentResource($student));
    }

    public function store(StudentStoreRequest $request)
    {
        $data = $request->validated();

        $student = $this->students->create($data);
        return $this->success(new StudentResource($student), 'Created', 201);
    }

    public function update(StudentUpdateRequest $request, $id)
    {
        $data = $request->validated();

        $student = $this->students->update((int) $id, $data);
        if (!$student) return $this->error('Not found', null, 404);
        return $this->success(new StudentResource($student), 'Updated');
    }

    public function destroy($id)
    {
        $deleted = $this->students->delete((int) $id);
        if (!$deleted) return $this->error('Not found', null, 404);
        return $this->success(null, 'Soft-deleted');
    }

    public function restore($id)
    {
        $student = $this->students->restore((int) $id);
        if (!$student) return $this->error('Not found', null, 404);
        return $this->success(new StudentResource($student), 'Restored');
    }
}
