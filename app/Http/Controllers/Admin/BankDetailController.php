<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankDetail;
use Illuminate\Support\Facades\Auth;

class BankDetailController extends Controller
{
    public function index()
    {
        $bankDetails = BankDetail::with('user')->latest()->paginate(20);
        return view('admin.bank-details.index', compact('bankDetails'));
    }

    public function approve(BankDetail $bankDetail)
    {
        $bankDetail->update([
            'approved'    => true,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Bank details approved.');
    }
}