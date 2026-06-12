<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->paginate(10); 
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:customers,email'],
            'nomor_hp' => ['required', 'string', 'max:20'],
            'alamat'   => ['required', 'string'],
        ]);

        Customer::create([
            'nama'     => $validated['nama'],
            'email'    => $validated['email'],
            'nomor_hp' => $validated['nomor_hp'],
            'alamat'   => $validated['alamat'],
        ]);
       
        return redirect()->route('customers.index')->with('success', 'Data Customer berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        // 
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id)    
    {
        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:customers,email,' . $id],
            'nomor_hp' => ['required', 'string', 'max:20'],
            'alamat'   => ['required', 'string'],
        ]);

        $customer = Customer::findOrFail($id);
        
        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
    }
}