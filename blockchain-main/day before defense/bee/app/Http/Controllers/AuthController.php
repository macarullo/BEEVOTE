<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Handle the application landing page.
     * Redirects to the appropriate dashboard if authenticated.
     */
    public function landing(): RedirectResponse
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            
            if ($user->isComelec()) {
                return redirect()->route('comelec.dashboard');
            }
            
            return redirect()->route('voter.dashboard');
        }

        return redirect()->route('login');
    }
}
