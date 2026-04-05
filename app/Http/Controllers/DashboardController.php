<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Complaint;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomer = Customer::count();
        $totalComplaint = Complaint::count();
        $pending = Complaint::where('status','Pending')->count();

        return view('dashboard',compact(
            'totalCustomer',
            'totalComplaint',
            'pending'
        ));
    }
}