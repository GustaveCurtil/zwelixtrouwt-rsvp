<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function createUsers() {
        User::updateOrCreate(
            ['name' => 'felixzegt'], // lookup condition
            ['password' => bcrypt('ja')] // values to update/create
        );

        User::updateOrCreate(
            ['name' => 'zoezegt'],
            ['password' => bcrypt('ja')]
        );
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        $naam = $request->input('name');
        $wachtwoord = $request->input('password');

        if (Auth::attempt(['name' => $naam, 'password' => $wachtwoord])) {
            return redirect()->back();
        }

        return back()->withErrors(['login' => 'Naam of wachtwoord is onjuist.']);   
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/ja');   
    }

    
}
