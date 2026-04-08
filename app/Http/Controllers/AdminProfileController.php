<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    // Show all pending and approved staff
    public function index()
    {
        $pending = User::where('role', 'staff')->where('status', 'pending')->get();
        $approved = User::where('role', 'staff')->where('status', 'approved')->get();

        return view('admin.profiles.index', compact('pending', 'approved'));
    }

    // Approve a staff account
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return redirect()->back()->with('success', 'User approved successfully.');
    }

    // Deny (delete) a pending staff account
    public function deny($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User denied and deleted.');
    }

    // Delete an approved staff profile
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted.');
    }
}
