<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use App\Http\Requests\GradeStoreRequest;
use App\Http\Requests\GradeUpdateRequest;
use App\Http\Resources\GradeResource;
use App\Services\GradeService;

class GradeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private GradeService $grades)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['student_id', 'course_id']);
        $list = $this->grades->list($filters, $request->input('per_page', 15));
        return $this->success(GradeResource::collection($list->loadMissing(['student', 'course'])));
    }

    public function store(GradeStoreRequest $request)
    {
        $data = $request->validated();

        try {
            $grade = $this->grades->create($data);
            return $this->success(new GradeResource($grade->load(['student', 'course'])), 'Created', 201);
        } catch (\DomainException $e) {
            return $this->error($e->getMessage(), null, 422);
        }
    }

    public function update(GradeUpdateRequest $request, $id)
    {
        $data = $request->validated();

        $grade = $this->grades->update((int) $id, $data);
        if (!$grade) return $this->error('Not found', null, 404);
        return $this->success(new GradeResource($grade->load(['student', 'course'])), 'Updated');
    }

    public function destroy($id)
    {
        $ok = $this->grades->delete((int) $id);
        return $this->success(null, $ok ? 'Deleted' : 'Not found');
    }
}
