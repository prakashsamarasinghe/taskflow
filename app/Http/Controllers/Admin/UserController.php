<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::select('id', 'name', 'email', 'role', 'created_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        // Prevent changing your own role
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot change your own role.');
        }

        // Validate the new role
        $validated = $request->validate([
            'role' => 'required|in:user,admin',
        ]);

        // Prevent removing the last Admin
        if ($user->role === 'admin' && $validated['role'] === 'user') {
            if (User::where('role', 'admin')->count() <= 1) {
                return back()->with('error', 'You cannot remove the last Admin.');
            }
        }

        // Update role
        $user->role = $validated['role'];
        $user->save();

        return redirect()->route('users.index')
            ->with('success', 'User role updated successfully.');
    }
}
