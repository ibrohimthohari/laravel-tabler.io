<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('pages.auth.login');
    }

    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $field => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($request->ajax() || $request->wantsJson()) {
                return $this->respondSuccess([
                    'user' => $user,
                    'redirect' => $this->redirectBasedOnRole($user),
                ], 'Login successful');
            }

            return redirect()->intended($this->redirectBasedOnRole($user));
        }

        if ($request->ajax() || $request->wantsJson()) {
            return $this->respondError('Invalid username or password.', 401);
        }

        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ])->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    protected function redirectBasedOnRole($user): string
    {
        // dd($user->hasRole('superadmin'));
        if ($user->hasRole('superadmin') || $user->hasRole('admin')) {
            return route('dashboard');
        }
        return route('dashboard');
    }
}
