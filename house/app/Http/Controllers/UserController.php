<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{

    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'role' => 'required' 
    ]);

    $user->update($request->only('name','email','role')); // 🔑 role shu yerda bo‘lishi kerak

    return redirect()->route('admin.users.index')
                     ->with('success','User yangilandi');
}


    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success','User o‘chirildi');
    }

    


}
