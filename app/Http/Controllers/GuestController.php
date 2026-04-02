<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'allergens' => 'nullable'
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

    public function signin(Request $request) 
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $guest = Guest::where('email', $validated['email'])
            ->where('first_name', $validated['first_name'])
            ->first();

        if (!$guest) {
            return redirect()->back()
                ->withErrors(['email' => 'E-mailadres en naam komen niet overeen.'])
                ->withInput();
        } else {
            session(['guest_id' => $guest->id]);
            session()->forget('invitation_slug');
            return redirect()->route('website');
        }
        

    }

    public function forgetGuest()
    {
        Auth::logout();


        session()->forget('guest_id');

        return redirect('/');
    }

    public function newGuest()
    {
        Auth::logout();
           
        $slug = session('invitation_slug');

        session()->forget('guest_id');

        if ($slug) {
            return redirect('/' . $slug);
        }

        return redirect('/');
    }
}
