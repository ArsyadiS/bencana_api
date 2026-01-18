<?php

namespace App\Http\Controllers;

use App\Models\Bencana;
use Illuminate\Http\Request;

class BencanaController extends Controller
{
    // GET /api/bencana
    public function index()
    {
        return response()->json(
            Bencana::all()
        );
    }

    // POST /api/bencana
    public function store(Request $request)
    {
        $request->validate([
            'nama_bencana' => 'required',
            'lokasi' => 'required',
            'tanggal' => 'required|date',
            'deskripsi' => 'required',
            'status' => 'required',
        ]);

        $bencana = Bencana::create([
            'nama_bencana' => $request->nama_bencana,
            'lokasi' => $request->lokasi,
            'tanggal' => $request->tanggal,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);
        return response()->json($bencana, 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bencana' => 'required',
            'lokasi' => 'required',
            'tanggal' => 'required|date',
            'deskripsi' => 'required',
            'status' => 'required',
        ]);

        $bencana = Bencana::findOrFail($id);

        $bencana->update([
            'nama_bencana' => $request->nama_bencana,
            'lokasi' => $request->lokasi,
            'tanggal' => $request->tanggal,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return response()->json($bencana);
    }
    // DELETE /api/bencana/{id}
    public function destroy($id)
    {
        // Cari data bencana, kalau tidak ketemu otomatis 404
        $bencana = Bencana::findOrFail($id);

        // Hapus data
        $bencana->delete();

        // Return response sukses
        return response()->json([
            'message' => 'Bencana berhasil dihapus'
        ], 200);
    }

}
