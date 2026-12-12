<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()?->hasVerifiedEmail()) {
            return redirect()->to($request->user()->defaultHomePath());
        }

        return view('auth.verify-email');
    }
}
