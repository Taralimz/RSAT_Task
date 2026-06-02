<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(20);
        return view('settings.users', compact('users'));
    }

    public function create()
    {
        return view('settings.user-form', ['user' => new User, 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => ['required', Password::min(8), 'confirmed'],
            'role'       => 'required|in:MANAGER,STAFF',
            'department' => 'nullable|string|max:255',
            'position'   => 'nullable|string|max:255',
            'level'      => 'nullable|string|max:255',
        ]);

        User::create(array_merge($validated, ['password' => Hash::make($validated['password'])]));

        return redirect()->route('users.index')->with('success', 'สร้างผู้ใช้สำเร็จ');
    }

    public function edit(User $user)
    {
        return view('settings.user-form', compact('user') + ['mode' => 'edit']);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,'.$user->id,
            'role'       => 'required|in:MANAGER,STAFF',
            'department' => 'nullable|string|max:255',
            'position'   => 'nullable|string|max:255',
            'level'      => 'nullable|string|max:255',
            'password'   => ['nullable', Password::min(8), 'confirmed'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'อัปเดตผู้ใช้สำเร็จ');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'ไม่สามารถลบตัวเองได้');
        $user->delete();
        return redirect()->route('users.index')->with('success', 'ลบผู้ใช้แล้ว');
    }
}
