<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'super_admin') {
            abort(403, 'Hanya Super Admin yang dapat mengelola akun pengelola.');
        }
    }

    public function index()
    {
        $this->ensureSuperAdmin();

        $admins = User::whereIn('role', ['super_admin', 'admin'])
            ->orderByRaw("CASE WHEN role = 'super_admin' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('admins'));
    }

    public function store(Request $request)
    {
        $this->ensureSuperAdmin();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,super_admin'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun pengelola baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $this->ensureSuperAdmin();

        if (!in_array($user->role, ['admin', 'super_admin'])) {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,super_admin'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($user->id === Auth::id() && $request->role !== 'super_admin') {
            return redirect()->back()->with('error', 'Anda tidak dapat menurunkan role akun Super Admin Anda sendiri.');
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data akun pengelola berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->ensureSuperAdmin();

        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (!in_array($user->role, ['admin', 'super_admin'])) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun pengelola berhasil dihapus.');
    }
}