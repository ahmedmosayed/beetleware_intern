<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserListController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of users in read-only mode.
     */
    public function index(): View
    {
        $users = User::paginate(15);
        return view('users.index', compact('users'));
    }
}
