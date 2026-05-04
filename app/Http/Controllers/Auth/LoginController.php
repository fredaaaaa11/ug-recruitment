<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_type' => 'required|in:staff,non_staff',
        ]);

        if ($request->login_type === 'staff') {
            return $this->loginAsStaff($request);
        }

        return $this->loginAsNonStaff($request);
    }

    private function loginAsStaff(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|string',
            'pin'      => 'required|string',
        ]);

        $user = User::where('staff_id', $request->staff_id)
                    ->where('is_active', true)
                    ->first();

        if (!$user || !Hash::check($request->pin, $user->pin)) {
            return back()->withErrors(['staff_id' => 'Invalid Staff ID or PIN.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        return $this->redirectAfterLogin($user);
    }

    private function loginAsNonStaff(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        return $this->redirectAfterLogin(Auth::user());
    }

   private function redirectAfterLogin(User $user)
{
    request()->session()->regenerate();

    // If staff login and PIN not yet changed
    if ($user->staff_id && !$user->pin_changed) {
        return redirect()->route('change-pin')
            ->with('warning', 'Please change your temporary PIN before continuing.');
    }

    return match(true) {
        $user->isAdmin() => redirect()->route('admin.dashboard'),
        default          => redirect()->route('applicant.dashboard'),
    };
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}