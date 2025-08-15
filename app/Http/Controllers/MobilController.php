<?php

namespace App\Http\Controllers;
use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $mobil = Mobil::all();
        return view('mobil.index', compact('mobil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mobil.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'merek'=>'required',
            'tipe'=>'required',
            'warna'=>'required',
            'jumlah_roda'=>'required',
            'nomor_mesin'=>'required|unique:mobil,nomor_mesin',
            'gambar'=>'required',
        ],[
            'merek.required'=>'merek harus diisi',
            'tipe.required'=>'tipe harus diisi',
             'warna.required'=>'warna harus diisi',
              'jumlah_roda.required'=>'jumlah_roda harus diisi',
              'nomor_mesin.required'=>'nomor_mesin harus diisi',
              'nomor_mesin.unique'=>'nomor_mesin sudah ada, silahkan ganti data nomor_mesin',
              'gambar.required'=>'gambar harus diisi',
        ]);
        $mobil= Mobil::create($request->all());
        return redirect()->route('mobil.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $mobil = Mobil::find($id);
        return view('mobil.show', compact('mobil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mobil= Mobil::find($id);
        return view('mobil.edit', compact('mobil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'merek' => 'required',
        'tipe' => 'required',
        'warna' => 'required',
        'jumlah_roda' => 'required',
        'nomor_mesin' => 'required|unique:mobil,nomor_mesin,' . $id,
        'gambar' => 'nullable',
    ]);

    $mobil = Mobil::find($id);
    $mobil->update($request->only(['merek', 'tipe', 'warna', 'jumlah_roda', 'nomor_mesin', 'gambar']));

    return redirect()->route('mobil.index')->with('success', 'mobil updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mobil = Mobil::find($id);
    $mobil->delete();

    return redirect()->route('mobil.index')->with('success', 'Mobil berhasil dihapus');
    }
}
