<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

use App\Models\User;

class LoginController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && $user->status !== 'active') {
            return back()->withErrors(['email' => 'Your account has been deactivated.']);
        }

        if ($this->authService->login($request->email, $request->password)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Login successful');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout(Request $request)
    {
        $this->authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
