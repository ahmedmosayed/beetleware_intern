<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Services\CourseService;

class CourseController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private CourseService $courses)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search']);
        $list = $this->courses->list($filters, $request->input('per_page', 15));
        return $this->success(\App\Http\Resources\CourseResource::collection($list));
    }

    public function show($id)
    {
        $course = $this->courses->find((int) $id);
        if (!$course) return $this->error('Not found', null, 404);
        return $this->success(new \App\Http\Resources\CourseResource($course));
    }

    public function store(\App\Http\Requests\CourseStoreRequest $request)
    {
        $data = $request->validated();

        $course = $this->courses->create($data);
        return $this->success(new \App\Http\Resources\CourseResource($course), 'Created', 201);
    }

    public function update(\App\Http\Requests\CourseUpdateRequest $request, $id)
    {
        $data = $request->validated();

        $course = $this->courses->update((int) $id, $data);
        if (!$course) return $this->error('Not found', null, 404);
        return $this->success(new \App\Http\Resources\CourseResource($course), 'Updated');
    }

    public function destroy($id)
    {
        $deleted = $this->courses->delete((int) $id);
        if (!$deleted) return $this->error('Not found', null, 404);
        return $this->success(null, 'Deleted');
    }
}
