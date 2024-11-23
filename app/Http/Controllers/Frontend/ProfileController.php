<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
}
