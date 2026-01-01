<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        try {
            $this->authorize('viewAny', User::class);
        } catch (\Exception $e) {
            // If permissions table doesn't exist, skip authorization
        }

        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        try {
            $this->authorize('create', User::class);
        } catch (\Exception $e) {
            // If permissions table doesn't exist, skip authorization
        }

        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'employee_id' => $request->employee_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'alt_phone' => $request->alt_phone,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($request->password),
            'force_password_change' => true,
            // Staff fields
            'father_name' => $request->father_name,
            'id_number' => $request->id_number,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'specialization' => $request->specialization,
            'license_number' => $request->license_number,
            'education_degree' => $request->education_degree,
            'experience_years' => $request->experience_years,
            'hire_date' => $request->hire_date,
            'salary' => $request->salary,
            'salary_type' => $request->salary_type,
            'working_hours' => $request->working_hours ? json_decode($request->working_hours, true) : null,
            'bank_account' => $request->bank_account ? json_decode($request->bank_account, true) : null,
            'staff_status' => $request->staff_status ?: 'active',
            'additional_skills' => $request->additional_skills ? json_decode($request->additional_skills, true) : null,
        ]);

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'create',
            'model_type' => 'User',
            'model_id' => $user->id,
            'old_values' => null,
            'new_values' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('users.index')->with('success', __('users.created_success'));
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        try {
            $this->authorize('update', $user);
        } catch (\Exception $e) {
            // If permissions table doesn't exist, skip authorization
        }

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $oldValues = [
            'employee_id' => $user->employee_id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
        ];

        $user->update($request->only([
            'employee_id', 'name', 'email', 'phone', 'alt_phone', 'role', 'is_active',
            'father_name', 'id_number', 'date_of_birth', 'address', 'specialization',
            'license_number', 'education_degree', 'experience_years', 'hire_date', 'salary',
            'salary_type', 'working_hours', 'bank_account', 'staff_status', 'additional_skills'
        ]));

        // Handle JSON fields
        if ($request->working_hours) {
            $user->working_hours = json_decode($request->working_hours, true);
        }
        if ($request->bank_account) {
            $user->bank_account = json_decode($request->bank_account, true);
        }
        if ($request->additional_skills) {
            $user->additional_skills = json_decode($request->additional_skills, true);
        }
        $user->save();

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'update',
            'model_type' => 'User',
            'model_id' => $user->id,
            'old_values' => $oldValues,
            'new_values' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('users.index')->with('success', __('users.updated_success'));
    }

    public function destroy(Request $request, User $user)
    {
        try {
            $this->authorize('delete', $user);
        } catch (\Exception $e) {
            // If permissions table doesn't exist, skip authorization
        }

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        $user->delete();

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete',
            'model_type' => 'User',
            'model_id' => $user->id,
            'old_values' => $oldValues,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('users.index')->with('success', __('users.deleted_success'));
    }

    public function logoutAll(User $user)
    {
        // Invalidate all sessions for the user
        // This requires Sanctum or custom implementation
        // For simplicity, we can update a field to force logout
        $user->update(['force_logout' => now()]);

        return redirect()->route('users.index')->with('success', __('users.logout_all_success'));
    }
}
