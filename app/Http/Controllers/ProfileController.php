<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('pages.profile', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone_number' => [
                'required',
                'regex:/^\+?\d{8,15}$/',
            ],
        ]);

        $user = $request->user();
        $user->fill($validated);
        $user->save();

        return back()->with('status', 'Profile updated');
    }
}


