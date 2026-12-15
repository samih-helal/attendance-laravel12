<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::where('department_id', $request->session()->get('user.department_id'))
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    /**
     * New users are always created in the manager's own department.
     */
    public function store(StoreUserRequest $request)
    {
        User::create($request->validated() + [
            'department_id' => $request->session()->get('user.department_id'),
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }
}
