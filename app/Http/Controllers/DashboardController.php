<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $users = null;

        if (Gate::allows('view-users')) {
            $users = User::orderByDesc('last_login_at')->get();
        }

        return view('dashboard', compact('user', 'users'));
    }
}
