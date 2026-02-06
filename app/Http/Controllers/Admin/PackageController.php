<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Http\Requests\Admin\PackageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pakets = Paket::latest()->paginate(10);
        return view('admin.paket.index', compact('pakets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.paket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PackageRequest $request)
    {
        $data = $request->validated();
        
        // Handle upload gambar
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('paket', 'public');
            $data['gambar'] = $gambarPath;
        }

        Paket::create($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Paket $paket)
    {
        return view('admin.paket.show', compact('paket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paket $paket)
    {
        return view('admin.paket.edit', compact('paket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PackageRequest $request, Paket $paket)
    {
        $data = $request->validated();

        // Handle upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($paket->gambar) {
                Storage::disk('public')->delete($paket->gambar);
            }
            
            $gambarPath = $request->file('gambar')->store('paket', 'public');
            $data['gambar'] = $gambarPath;
        }

        $paket->update($data);

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paket $paket)
    {
        // Hapus gambar jika ada
        if ($paket->gambar) {
            Storage::disk('public')->delete($paket->gambar);
        }

        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket berhasil dihapus.');
    }

    /**
     * Toggle status aktif paket
     */
    public function toggleStatus(Paket $paket)
    {
        $paket->update(['aktif' => !$paket->aktif]);

        $status = $paket->aktif ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Paket berhasil $status.");
    }
}