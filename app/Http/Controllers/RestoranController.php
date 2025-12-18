<?php

namespace App\Http\Controllers;

use App\Models\Restoran;
use Illuminate\Http\Request;

class RestoranController extends Controller
{
    public function index()
    {
        $restorans = Restoran::all();

        return response()->json([
            'success' => true,
            'data' => $restorans
        ]);
    }

    public function show($id)
    {
        $restoran = Restoran::with('menus')->find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $restoran
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'email'   => 'required|email|unique:restorans,email',
            'alamat'  => 'required|string',
            'no_telp' => 'required|string'
        ]);

        $restoran = Restoran::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil ditambahkan',
            'data' => $restoran
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $restoran = Restoran::find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama'    => 'sometimes|required|string|max:255',
            'email'   => 'sometimes|required|email|unique:restorans,email,' . $id,
            'alamat'  => 'sometimes|required|string',
            'no_telp' => 'sometimes|required|string'
        ]);

        $restoran->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil diupdate',
            'data' => $restoran
        ]);
    }

    public function destroy($id)
    {
        $restoran = Restoran::find($id);

        if (!$restoran) {
            return response()->json([
                'success' => false,
                'message' => 'Restoran tidak ditemukan'
            ], 404);
        }

        $restoran->delete();

        return response()->json([
            'success' => true,
            'message' => 'Restoran berhasil dihapus'
        ]);
    }
}
