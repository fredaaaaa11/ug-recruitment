<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class ChangePinController extends Controller
{
    public function show()
    {
        return view('auth.change-pin');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_pin' => 'required|string',
            'new_pin'     => 'required|string|min:4|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_pin, $user->pin)) {
            return back()->withErrors(['current_pin' => 'Current PIN is incorrect.']);
        }

        $user->update([
            'pin'         => bcrypt($request->new_pin),
            'pin_changed' => true,
        ]);

        return redirect()->route('applicant.dashboard')
            ->with('success', 'PIN changed successfully.');
    }
}