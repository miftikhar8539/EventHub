<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /** The answer is the same for every email, so it never tells who has an account. */
    public function sendResetLinkEmail(Request $request)
    {
        Password::sendResetLink($request->validate(['email' => ['required', 'email']]));

        return back()->with('status', 'If an account uses this email, a link is on its way.');
    }
}
