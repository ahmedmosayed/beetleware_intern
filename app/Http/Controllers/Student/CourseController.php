<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    use ApiResponseTrait;

    public function courses(Request $request)
    {
        $user = $request->user();
        $courses = $user->courses()->paginate($request->input('per_page', 15));
        return $this->success(\App\Http\Resources\CourseResource::collection($courses));
    }
}
