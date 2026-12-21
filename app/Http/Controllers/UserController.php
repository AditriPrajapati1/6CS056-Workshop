<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('view-users');

        return view('admin.users.index', [
            'users' => User::query()->latest()->get([
                'id',
                'name',
                'email',
                'role',
                'created_at',
            ]),
        ]);
    }
}
