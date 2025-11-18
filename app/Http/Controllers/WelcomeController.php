<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->name !== 'guest' && ! empty($user->phone_number)) {
            return redirect()->route('orders.history');
        }

        return view('pages.welcome', compact('user'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone_number' => [
                'required',
                'regex:/^\+?\d{8,15}$/',
            ],
        ]);

        $user->fill($validated);
        $user->save();

        return redirect()->route('orders.history')->with('status', 'Profile updated');
    }
}


