<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Menampilkan semua data customer
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    // Menampilkan form tambah customer
    public function create()
    {
        return view('customers.create');
    }

    // Menyimpan data customer
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255'
        ]);

        Customer::create($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Customer berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    // Update data customer
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255'
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Customer berhasil diupdate!');
    }

    // Hapus data customer
    public function destroy($id)
    {
        Customer::destroy($id);

        return redirect()->route('dashboard')
                         ->with('success', 'Customer berhasil dihapus!');
    }
}