<?php

namespace App\Http\Controllers;

use App\Models\Suppliers;
use Illuminate\Http\Request;

class SuppliersController extends Controller
{
    public function index()
    {
        $suppliers = Suppliers::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3|max:64',
            'address'  => 'required',
            'province' => 'required',
            'city'     => 'required',
            'postcode' => 'required|unique:suppliers,postcode',
            'phone'    => 'required',
            'fax'      => 'required',
        ], [
            'name.required'     => 'Name harus diisi',
            'address.required'  => 'Address harus diisi',
            'province.required' => 'Province harus diisi',
            'city.required'     => 'City harus diisi',
            'postcode.required' => 'Postcode harus diisi',
            'postcode.unique'   => 'Postcode sudah ada, silahkan ganti data postcode',
            'phone.required'    => 'Phone harus diisi',
            'fax.required'      => 'Fax harus diisi',
        ]);

        Suppliers::create($request->all());

        return redirect()->route('suppliers.index')
            ->with('success', 'Data suppliers berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $suppliers = Suppliers::findOrFail($id);
        return view('suppliers.show', compact('suppliers'));
    }

    public function edit(string $id)
    {
        $suppliers = Suppliers::findOrFail($id);
        return view('suppliers.edit', compact('suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'     => 'required|min:3|max:64',
            'address'  => 'required',
            'province' => 'required',
            'city'     => 'required',
            'postcode' => 'required|unique:suppliers,postcode,' . $id,
            'phone'    => 'required',
            'fax'      => 'required',
        ], [
            'name.required'     => 'Name harus diisi',
            'address.required'  => 'Address harus diisi',
            'province.required' => 'Province harus diisi',
            'city.required'     => 'City harus diisi',
            'postcode.required' => 'Postcode harus diisi',
            'postcode.unique'   => 'Postcode sudah ada, silahkan ganti data postcode',
            'phone.required'    => 'Phone harus diisi',
            'fax.required'      => 'Fax harus diisi',
        ]);

        $suppliers = Suppliers::findOrFail($id);
        $suppliers->update($request->all());

        return redirect()->route('suppliers.index')
            ->with('success', 'Data suppliers berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $suppliers = Suppliers::findOrFail($id);
        $suppliers->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Data suppliers berhasil dihapus');
    }
}
