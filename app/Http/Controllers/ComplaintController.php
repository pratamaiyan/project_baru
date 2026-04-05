<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Customer;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with('customer')->get();
        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('complaints.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'complaint' => 'required',
            'status' => 'required'
        ]);

        Complaint::create($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Keluhan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $complaint = Complaint::findOrFail($id);
        $customers = Customer::all();

        return view('complaints.edit', compact('complaint', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Keluhan berhasil diupdate!');
    }

    public function destroy($id)
    {
        Complaint::destroy($id);

        return redirect()->route('dashboard')
                         ->with('success', 'Keluhan berhasil dihapus!');
    }
}