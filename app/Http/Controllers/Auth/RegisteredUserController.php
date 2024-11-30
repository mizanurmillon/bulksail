<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Helpers\Helper;
use Illuminate\View\View;
use App\Models\BusinessUser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Mail\BusinessAccountMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Notifications\BusinessAccountRegistrationNotification;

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
        // Validate the request data
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:' . User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
            'accountType' => ['required'],
            'island' => ['required','in:Tortola,St. Thomas,St. Croix,St. Maarten'],
        ]);

        // Handle file upload for trade license
        if ($request->hasFile('trade_license') && $request->file('trade_license')->isValid()) {
            $trade_license = Helper::fileUpload($request->file('trade_license'), 'user/trade_license', getFileName($request->file('trade_license')));
        } else {
            $trade_license = null;
        }

        // Determine role and status based on account type
        if ($request->accountType == 'business') {
            $role = 'business';
            $status = 'inactive';
        } else {
            $role = 'user';
            $status = 'active';
        }

        // Create user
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

        // Create the business user
        $businessUser = BusinessUser::create([
            'user_id' => $user->id,
            'business_name' => $request->business_name,
            'trade_license' => $trade_license
        ]);

        // Notify the user if it's a business account
        if ($request->accountType == 'business') {
            // Send the notification to the user
            // $user->notify(new BusinessAccountRegistrationNotification($user, 'Your business account has been successfully registered. Please wait for admin approval.'));

            // Optionally, notify the admins as well
            $adminUsers = User::where('role', 'admin')->get();
            foreach ($adminUsers as $admin) {
                $admin->notify(new BusinessAccountRegistrationNotification($user, 'New business account has been registered. Please review the account'));
                Mail::to($admin->email)->send(new BusinessAccountMail($user));
            }
            // Send email verification for business accounts
            // $user->sendEmailVerificationNotification();

            // Flash message and redirect
            flash()->success('Registration successful. Please wait for admin approval.');
            return redirect(route('login', absolute: false));
        }

        // Login the user and redirect if not a business account
        Auth::login($user);
        flash()->success('Registration successful.');
        return redirect(route('home', absolute: false));
    }
}
