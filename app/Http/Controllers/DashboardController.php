<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    // ---------------- DASHBOARD PAGE ----------------
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('dashboard');
    }

    // ---------------- USERS TABLE + SEARCH + PAGINATION ----------------
public function tables(Request $request)
{
    $user = auth()->user();

    // 👉 ADMIN: show all users
    if ($user->role === 'admin') {
        $query = User::orderBy('id', 'DESC');

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('username', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $users = $query->paginate(10);
    }
    else {
        // 👉 NORMAL USER: show only his record
        $users = User::where('id', $user->id)->paginate(1);
    }

    // AJAX pagination
    if ($request->ajax()) {
        return view('users.pagination_data', compact('users'))->render();
    }

    return view('tables', compact('users'));
}




}
