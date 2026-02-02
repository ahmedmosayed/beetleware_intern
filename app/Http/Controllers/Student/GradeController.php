<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    use ApiResponseTrait;

    public function grades(Request $request)
    {
        $user = $request->user();
        $grades = $user->grades()->with('course')->paginate($request->input('per_page', 15));
        return $this->success($grades);
    }
}
