<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display user management page.
     */
    public function index(): View
    {
        $users = User::latest()->get();
        $pendingUsers = User::where('is_approved', false)->latest()->get();

        return view('admin.users', compact('users', 'pendingUsers'));
    }

    /**
     * Approve a user.
     */
    public function approve(User $user): RedirectResponse
    {
        $user->update(['is_approved' => true]);

        return redirect()->route('admin.users')->with('success', $user->name.' has been approved successfully.');
    }

    /**
     * Reject/unapprove a user.
     */
    public function reject(User $user): RedirectResponse
    {
        $user->update(['is_approved' => false]);

        return redirect()->route('admin.users')->with('success', $user->name.' has been unapproved.');
    }
}
