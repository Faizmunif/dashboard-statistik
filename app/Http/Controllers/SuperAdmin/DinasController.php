<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use Illuminate\Http\Request;

class DinasController extends Controller
{
    public function index()
    {
        $dinas = Dinas::latest()->paginate(10);

        return view('super-admin.dinas.index', compact('dinas'));
    }

    public function create()
    {
        return view('super-admin.dinas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dinas' => 'required|string|max:255|unique:dinas,nama_dinas',
            'deskripsi' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        Dinas::create([
            'nama_dinas' => $validated['nama_dinas'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('dinas.index')
            ->with('success', 'Dinas berhasil ditambahkan.');
    }

    public function toggleStatus(Dinas $dina)
    {
        $dina->update([
            'is_active' => ! $dina->is_active,
        ]);

        $message = $dina->is_active
            ? 'Dinas berhasil diaktifkan.'
            : 'Dinas berhasil dinonaktifkan.';

        return redirect()
            ->route('dinas.index')
            ->with('success', $message);
    }
}