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




        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'status' => 'active'])) {
            $request->authenticate();
            $request->session()->regenerate();
            flash()->success('Login Successfully');

            if(request('special_order')){
                return redirect()->intended(route('checkout', absolute: false));
            }
            if (Auth::user()->role == 'admin') {
                return redirect()->intended(route('dashboard', absolute: false));
            }else{
                return redirect()->intended(route('home', absolute: false));
            }
        }else{
            flash()->error('Login Failed! Your account not approved please contact admin');
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }


    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        flash()->success('Logout Successfully');
        return redirect('/');
    }
}
