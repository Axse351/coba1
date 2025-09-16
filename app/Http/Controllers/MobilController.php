<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index()
    {
        $mobils = Mobil::all();
        return view('mobils.index', compact('mobils'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mobil' => 'required|string|max:255',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
        ]);

        Mobil::create($request->all());

        return redirect()->back()->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $field = array_key_first($request->all()); // ambil field pertama
        $mobil->$field = $request->$field;
        $mobil->save();

        return response()->json(['success' => true]);
    }
}
