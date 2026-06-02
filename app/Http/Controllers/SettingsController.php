<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,'.$user->id,
            'department' => 'nullable|string|max:255',
            'position'   => 'nullable|string|max:255',
            'level'      => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return back()->with('success', __('messages.profile_updated'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', __('messages.password_updated'));
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'theme'    => 'required|in:light,dark',
            'language' => 'required|in:en,th',
        ]);

        auth()->user()->update($request->only('theme', 'language'));

        return back()->with('success', __('messages.preferences_updated'));
    }

    public function updateUsers(Request $request)
    {
        // Manager-only: manage all users list
        abort_if(! auth()->user()->isManager(), 403);

        return view('settings.users', ['users' => \App\Models\User::orderBy('name')->get()]);
    }
}
