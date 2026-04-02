<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function answer(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => 'required|email|confirmed|unique:guests,email',
            'email_confirmation' => 'required|email',
            'coming_to_option_1' => 'nullable|in:0,1',
            'coming_to_option_2' => 'nullable|in:0,1',
            'coming_to_option_3' => 'nullable|in:0,1',
            'coming_to_option_4' => 'nullable|in:0,1',
        ]);

        $guestId = session('guest_id');
        $guest = $guestId ? Guest::find($guestId) : null;
        
        if ($guest) {
            if ($guest->hasSubmitted()) {
                return redirect()->route('already-submitted');
            }

            unset($validated['email_confirmation']);
            $guest->update($validated);
            return redirect()->route('website');
        } else {
            return redirect()->back()->with('error', 'Probeer nog eens via de uitnodigingslink.');
        }
    }

    public function forgetGuest()
    {
        session()->forget('guest_id');
        return redirect('/');
    }
}
