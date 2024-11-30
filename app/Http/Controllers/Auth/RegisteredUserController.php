<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Mail\BusinessAccountMail;
use App\Models\BusinessUser;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // dd($request->all());
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
            'accountType' => ['required'],
            'island' => ['required','in:Tortola,St. Thomas,St. Croix,St. Maarten'],
        ]);

        if ($request->hasFile('trade_license') && $request->file('trade_license')->isValid()) {
            $trade_license = Helper::fileUpload($request->file('trade_license'), 'user/trade_license', getFileName($request->file('trade_license')));
        } else {
            $trade_license = null;
        }
        if($request->accountType == 'business') {
            $role = 'business';
            $status = 'inactive';
        }else{
            $role = 'user';
            $status = 'active';
        }
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'account_type' => $request->accountType,
            'island' => $request->island,
            'address' => $request->address,
            'status' => $status,
            'role' => $role
        ]);

        $businessUser = BusinessUser::create([
            'user_id' => $user->id,
            'business_name' => $request->business_name,
            'trade_license' => $trade_license
        ]);
        $admin = User::where('role', 'admin')->get();
        event(new Registered($user));
        if ($request->accountType == 'business') {
            $admin->each(function ($admin) use ($businessUser) {
                Mail::to($admin->email)->send(new BusinessAccountMail($businessUser));
            });
            // Mail::to($admin->email)->send(new BusinessAccountMail($businessUser));
            flash()->success('Registration Successfully Please wait for admin approval');
            return redirect(route('login', absolute: false));
        }
        Auth::login($user);
        flash()->success('Registration Successfully');
        return redirect(route('home', absolute: false));
    }
}
