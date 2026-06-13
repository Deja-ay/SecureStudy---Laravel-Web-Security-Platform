<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * List all users and their roles.
     */
    public function listUsers()
    {
        $users = User::with('roles')->get();
        $roles = Role::all();
        return view('admin.users', compact('users', 'roles'));
    }

    /**
     * Update roles for a specific user.
     * 6. Only an admin can assign the instructor or course_admin roles.
     */
    public function updateUserRole(Request $request, User $user)
    {
        $adminUser = Auth::user();

        // Check if current user is an admin
        if (!$adminUser->hasRole('admin')) {
            return back()->with('error', 'Unauthorized. Only system administrators can assign roles.');
        }

        $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        $submittedRoleIds = $request->input('roles', []);
        $submittedRoles = Role::whereIn('id', $submittedRoleIds)->pluck('name')->toArray();

        // Get the instructor and course_admin role names
        $restrictedRoles = ['instructor', 'course_admin'];

        // If target user currently has instructor/course_admin, or is being assigned instructor/course_admin:
        // Confirm the active session user is an admin.
        $isChangingRestrictedRoles = false;
        foreach ($restrictedRoles as $r) {
            $currentlyHas = $user->hasRole($r);
            $willHave = in_array($r, $submittedRoles);
            if ($currentlyHas !== $willHave) {
                $isChangingRestrictedRoles = true;
                break;
            }
        }

        if ($isChangingRestrictedRoles && !$adminUser->hasRole('admin')) {
            abort(403, 'Unauthorized. Only a system administrator can assign the instructor or course_admin roles.');
        }

        // Sync the user roles
        $user->roles()->sync($submittedRoleIds);

        return back()->with('success', "Roles for {$user->name} updated successfully.");
    }
}
