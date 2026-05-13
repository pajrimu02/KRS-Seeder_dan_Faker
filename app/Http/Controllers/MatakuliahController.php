<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;


class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matakuliah = Matakuliah::all();
        return view('matakuliah.index', compact('matakuliah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       Matakuliah::create([
    'kode_matakuliah' => $request->kode_matakuliah,
    'nama_matakuliah' => $request->nama_matakuliah,
    'sks' => $request->sks,
]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
                'kode_matakuliah' => 'required|unique:matakuliah,kode_matakuliah',
                'nama_matakuliah' => 'required|min:3',
                'sks' => 'required|integer|min:1|max:6',
            ], [
                'kode_matakuliah.required' => 'Kode matakuliah wajib diisi',
                'kode_matakuliah.unique' => 'Kode matakuliah sudah digunakan',

                'nama_matakuliah.required' => 'Nama matakuliah wajib diisi',
                'nama_matakuliah.min' => 'Nama matakuliah minimal 3 karakter',

                'sks.required' => 'SKS wajib diisi',
                'sks.integer' => 'SKS harus berupa angka',
                'sks.min' => 'SKS minimal 1',
                'sks.max' => 'SKS maksimal 6',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $matakuliah = Matakuliah::where('kode_matakuliah', $id)->firstOrFail();
        return view('matakuliah.show', compact('matakuliah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $matakuliah = Matakuliah::all();
        $edit = Matakuliah::where('kode_matakuliah', $id)->firstOrFail();
        return view('matakuliah.edit', compact('edit', 'matakuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
{
            $matkul = Matakuliah::where('kode_matakuliah', $id)->firstOrFail();

            $matkul->update([
                'kode_matakuliah' => $request->kode_matakuliah,
                'nama_matakuliah' => $request->nama_matakuliah,
                'sks' => $request->sks,
            ]);

            return redirect()->route('matakuliah.index')
                ->with('success', 'Data berhasil diupdate');
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Matakuliah::destroy($id);

    return redirect()->route('matakuliah.index')
        ->with('success', 'Data berhasil dihapus');
    }
}
