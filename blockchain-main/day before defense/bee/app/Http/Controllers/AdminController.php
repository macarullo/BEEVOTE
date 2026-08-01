<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * List all users with filtering and pagination.
     */
    public function usersIndex(Request $request): \Illuminate\View\View
    {
        $search = $request->get('search');
        $role = $request->get('role');

        $query = User::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show detailed user profile and role management.
     */
    public function usersShow(User $user): \Illuminate\View\View
    {
        return view('admin.users.show', compact('user'));
    }

    public function dashboard(): \Illuminate\View\View
    {
        $totalVoters = User::where('role', 'voter')->count();
        $activeElectionsCount = \App\Models\Election::where('status', 'active')->count();
        
        $logs = \App\Models\SystemLog::whereIn('severity', ['info', 'warning'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalVoters',
            'activeElectionsCount',
            'logs'
        ));
    }

    // ─────────────────────────────────────────────────────────────
    // Assign a new role to a user (Admin only)
    // ─────────────────────────────────────────────────────────────
    public function assignRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('assignRole', $user);

        $request->validate([
            'role' => 'required|in:admin,comelec,voter,judge',
        ]);

        $oldRole = $user->role;
        $user->update(['role' => $request->role]);

        \App\Models\SystemLog::record(
            action: 'ROLE_ASSIGNMENT',
            details: "User {$user->email} role changed from {$oldRole} to {$request->role} by Admin ID: " . auth()->id(),
            severity: 'warning',
            request: $request
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Role updated successfully.');
    }

    public function suspend(User $user, Request $request): RedirectResponse
    {
        $this->authorize('suspend', $user);

        $user->update(['status' => 'suspended']);

        \App\Models\SystemLog::record(
            action: 'USER_SUSPENSION',
            details: "User {$user->email} was suspended from the system by Admin ID: " . auth()->id(),
            severity: 'critical',
            request: $request
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'User suspended successfully.');
    }

    /**
     * LIVE ERROR MONITOR
     */
    public function errorMonitor(Request $request): \Illuminate\View\View
    {
        $severity = $request->get('severity');
        
        $query = \App\Models\SystemLog::with('user');

        if ($severity === 'warning') {
            $query->where('severity', 'warning');
        } elseif ($severity === 'error') {
            $query->whereIn('severity', ['error', 'critical']);
        } else {
            $query->whereIn('severity', ['error', 'critical', 'warning']);
        }

        $errors = $query->latest()->paginate(8)->withQueryString();

        return view('admin.errors', compact('errors'));
    }
}
