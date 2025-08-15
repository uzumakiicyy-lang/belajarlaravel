<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customers::all();
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3|max:64',
            'address'  => 'required',
            'province' => 'required',
            'city'     => 'required',
            'phone'    => 'required',
            'email'    => 'required|email',
        ], [
            'name.required'     => 'Name harus diisi',
            'address.required'  => 'Address harus diisi',
            'province.required' => 'Province harus diisi',
            'city.required'     => 'City harus diisi',
            'phone.required'    => 'Phone harus diisi',
            'email.required'    => 'Email harus diisi',
            'email.email'       => 'Format email tidak valid',
        ]);

        Customers::create($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Data customers berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $customers = Customers::findOrFail($id);
        return view('customers.show', compact('customers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $customers = Customers::findOrFail($id);
        return view('customers.edit', compact('customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'name'     => 'required|min:3|max:64',
            'address'  => 'required',
            'province' => 'required',
            'city'     => 'required',
            'phone'    => 'required',
            'email'    => 'required|email',
        ], [
            'name.required'     => 'Name harus diisi',
            'address.required'  => 'Address harus diisi',
            'province.required' => 'Province harus diisi',
            'city.required'     => 'City harus diisi',
            'phone.required'    => 'Phone harus diisi',
            'email.required'    => 'Email harus diisi',
            'email.email'       => 'Format email tidak valid',
        ]);

        $customers = Customers::findOrFail($id);
        $customers->update($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Data customers berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $customers = Customers::findOrFail($id);
        $customers->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Data customers berhasil dihapus');
    }
}
