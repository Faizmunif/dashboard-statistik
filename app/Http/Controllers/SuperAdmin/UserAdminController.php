<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserAdminController extends Controller
{
    public function index()
    {
        $admins = User::with('dinas')
            ->where('role', 'admin')
            ->latest()
            ->paginate(10);

        return view(
            'super-admin.admin.index',
            compact('admins')
        );
    }

    public function create()
    {
        $dinas = Dinas::where('is_active', true)
            ->orderBy('nama_dinas')
            ->get();

        return view(
            'super-admin.admin.create',
            compact('dinas')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'dinas_id' => 'required|exists:dinas,id',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'dinas_id' => $validated['dinas_id'],
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit(User $admin)
    {
        $dinas = Dinas::where('is_active', true)
            ->orderBy('nama_dinas')
            ->get();

        return view(
            'super-admin.admin.edit',
            compact('admin', 'dinas')
        );
    }

    public function update(Request $request, User $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'dinas_id' => 'required|exists:dinas,id',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'dinas_id' => $validated['dinas_id'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $admin->update($data);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Admin berhasil diperbarui.');
    }

    public function toggleStatus(User $admin)
    {
        $admin->update([
            'is_active' => ! $admin->is_active,
        ]);

        $message = $admin->is_active
            ? 'Admin berhasil diaktifkan.'
            : 'Admin berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.index')
            ->with('success', $message);
    }
}