<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use App\Models\PasswordRest;
use App\Models\User;
use App\Notifications\PasswordRestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('frontend.layouts.profile.index');
    }

    public function logout()
    {
        Auth::logout();
        flash()->success('Logout Successfully');
        return redirect()->route('home');
    }

    public function UpdateProfile(Request $request)
    {

        $user = Auth::user();
        $user->account_type = $request->accountType;
        $user->island = $request->island;
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->username = $request->username;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->address = $request->address;
        $user->save();

        BusinessUser::updateOrCreate(
            ['user_id' => $user->id],
            ['business_name' => $request->business_name]
        );

        flash()->success('Profile Updated Successfully');
        return redirect()->route('profile');
    }

    public function ResetPassword()
    {
        return view('frontend.layouts.profile.reset-password');
    }

    public function ResetPasswordPost(Request $request)
    {
        $user_info = User::where('email', $request->email)->first();
        if(User::where('email', $request->email)->exists()){
            if(PasswordRest::where('user_id', $user_info->id)->exists()){
                PasswordRest::where('user_id', $user_info->id)->delete();
            }
            $user = PasswordRest::create([
                'user_id' => $user_info->id,
                'token' => uniqid()
            ]);
            Notification::send($user_info, new PasswordRestNotification($user));
            flash()->success('Reset password link sent to your email');
            return redirect()->back();
        }else{
            flash()->error('Email not found');
            return redirect()->back();
        }
    }

    public function ResetPasswordFrom($token)
    {
        if(PasswordRest::where('token', $token)->exists()){
            return view('frontend.layouts.profile.reset-password-from', compact('token'));
        }else{
            flash()->error('Token expired or invalid');
            return redirect()->route('password.request');
        }
    }

    public function passwordUpdate(Request $request, $token)
    {
        $request->validate([
            'password' => ['required','string','min:8','confirmed'],
        ]);
        $user_info = PasswordRest::where('token', $token)->first();
        if(PasswordRest::where('token', $token)->exists()){
            User::where('id',$user_info->user_id)->update([
                'password' => Hash::make($request->password)
            ]);
            PasswordRest::where('token', $token)->delete();
            flash()->success('Password updated successfully');
            return redirect()->route('login');
        }else{
            flash()->error('Token expired or invalid');
            return redirect()->route('password.request');
        }
    }
}
