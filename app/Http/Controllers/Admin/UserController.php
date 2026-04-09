<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\ActivityLog;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $staff    = User::where('role', 'staff')->latest()->get();
        $verifiers = User::where('role', 'verifier')->latest()->get();

        return view('admin.users.index', compact('staff', 'verifiers'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        ActivityLog::record('CREATE_USER', "Membuat user baru: {$user->name} (role: {$user->role})");

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} berhasil dibuat.");
    }

    public function edit(User $user)
    {
        abort_if($user->isAdmin(), 403);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->isAdmin(), 403);

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', "unique:users,email,{$user->id}"],
            'is_active' => ['boolean'],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name      = $validated['name'];
        $user->email     = $validated['email'];
        $user->is_active = $request->boolean('is_active');

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        ActivityLog::record('UPDATE_USER', "Update user: {$user->name}");

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        abort_if($user->isAdmin(), 403);

        $name = $user->name;
        $user->delete();

        ActivityLog::record('DELETE_USER', "Menghapus user: {$name}");

        return redirect()->route('admin.users.index')
            ->with('success', "User {$name} berhasil dihapus.");
    }

    // ─── Assignment ────────────────────────────────────────────────
    public function assignmentIndex()
    {
        $assignments = StaffAssignment::with(['staff', 'verifier'])->get();
        $staff       = User::where('role', 'staff')->where('is_active', true)->get();
        $verifiers   = User::where('role', 'verifier')->where('is_active', true)->get();

        return view('admin.assignments.index', compact('assignments', 'staff', 'verifiers'));
    }

    public function assignmentStore(Request $request)
    {
        $validated = $request->validate([
            'staff_id'    => ['required', 'exists:users,id'],
            'verifier_id' => ['required', 'exists:users,id'],
        ]);

        // Pastikan keduanya memiliki role yang benar
        $staff    = User::findOrFail($validated['staff_id']);
        $verifier = User::findOrFail($validated['verifier_id']);

        abort_if(! $staff->isStaff(), 422, 'User bukan staff.');
        abort_if(! $verifier->isVerifier(), 422, 'User bukan verifier.');

        StaffAssignment::firstOrCreate([
            'staff_id'    => $staff->id,
            'verifier_id' => $verifier->id,
        ]);

        ActivityLog::record(
            'ASSIGN_STAFF',
            "Menugaskan {$staff->name} ke verifier {$verifier->name}"
        );

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Penugasan berhasil disimpan.');
    }

    public function assignmentDestroy(StaffAssignment $assignment)
    {
        $assignment->delete();

        ActivityLog::record('REMOVE_ASSIGNMENT', "Menghapus penugasan ID {$assignment->id}");

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Penugasan berhasil dihapus.');
    }
}
