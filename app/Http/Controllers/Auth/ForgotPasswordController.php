<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function showForgotForm(): View
    {
        return view('pages.auth.forgot-password');
    }

    public function sendResetLink(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink($validated);

        if ($status === Password::RESET_LINK_SENT) {
            if ($request->ajax() || $request->wantsJson()) {
                return $this->respondSuccess(null, 'Password reset link sent to your email.');
            }
            return back()->with('status', __($status));
        }

        if ($request->ajax() || $request->wantsJson()) {
            return $this->respondError(__($status), 400);
        }

        return back()->withErrors(['email' => __($status)]);
    }
}
