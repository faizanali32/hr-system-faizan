<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // make sure this is added

class ProfileController extends Controller
{
    /**
     * Show the profile page.
     */
    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Update profile information.
     */
    
public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->hasFile('profile_image')) {
    if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
        Storage::disk('public')->delete($user->profile_image);
    }

    $image = $request->file('profile_image');
    $path = $image->store('profiles', 'public');
    $user->profile_image = $path;
}


    $user->save();

    return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
}

    

    
   /**
 * Update password.
 */
public function updatePassword(Request $request)
{
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('profile.edit')->withErrors(['error' => 'User not found.']);
    }

    $request->validate([
        'current_password' => ['required', function ($attribute, $value, $fail) use ($user) {
            if (!Hash::check($value, $user->password)) {
                $fail('Incorrect password.');
            }
        }],
        'new_password' => 'required|min:8|confirmed',
    ]);

    // ✅ Update and save new password
    $user->password = Hash::make($request->new_password);
    $user->save(); // 🔴 This was missing

    return redirect()->route('profile.edit')->with('success', 'Password changed successfully.');
}


}
