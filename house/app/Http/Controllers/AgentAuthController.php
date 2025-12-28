<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgentAuthController extends Controller
{
    public function loginForm()
{
    return view('agent.login');
}

public function login(Request $request)
{
    $data = $request->validate([
        'phone' => 'required',
        'password' => 'required',
    ]);

    if (auth()->guard('agent')->attempt($data)) {
        return redirect()->route('agent.dashboard');
    }

    return back()->withErrors(['error' => 'Parol yoki telefon noto‘g‘ri']);
}

public function logout()
{
    auth()->guard('agent')->logout();
    return redirect()->route('agent.login');
}

}
