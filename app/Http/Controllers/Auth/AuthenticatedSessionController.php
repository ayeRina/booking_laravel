<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Prepare welcome toast data
        $title = 'Welcome Back!';
        $message = "Hello, {$user->name}!\nYou have successfully logged in.\nEnjoy your stay at AzulShore Beach Resort!";

        $request->session()->flash('toast', [
            'title' => $title,
            'message' => $message,
            'type' => 'success',
        ]);

        // Redirect based on role
        $target = $user->is_admin ? route('admin.dashboard') : route('home');

        return redirect()->intended($target);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $name = optional(Auth::user())->name;

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Flash goodbye toast after logout
        $title = 'Goodbye!';
        $message = 'You have successfully logged out.\nWe hope to see you again soon!';

        return redirect('/')->with('toast', [
            'title' => $title,
            'message' => $message,
            'type' => 'success',
        ]);
    }
}
