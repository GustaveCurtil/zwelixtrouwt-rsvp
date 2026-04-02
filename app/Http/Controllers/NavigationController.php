<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class NavigationController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function rsvp()
    {
        $user = Auth::user();
        $guestId = session('guest_id');
        $guest = $guestId ? Guest::find($guestId) : null;
        $invitation = null;
        if ($guest) {
            if ($guest->email || $user) {
                return redirect()->route('website');
            }
            if ($guest->invitation_slug === 'speciale-uitnodiging-voor-jou') {
                $invitation = 'A';
            } elseif ($guest->invitation_slug === 'een-uitnodiging-voor-een-trouwfeest') {
                $invitation = 'B';
            } elseif ($guest->invitation_slug === 'feest-feest-feest-feest') {
                $invitation = 'C';
            }
        }

        return view('rsvp', ['guest' => $guest, 'invitation' => $invitation]);
    }

    public function alreadySubmitted()
    {
        $guestId = session('guest_id');
        $guest = $guestId ? Guest::find($guestId) : null;

        if ($guest) {
            $invitation = session('invitation');
            if ($invitation) {
               return redirect('/' . $invitation) ;
            }
            return view('already-submitted', ['guest' => $guest]); // create this blade with Yes / No buttons
        } else {
            return redirect('/');
        }
        
    }

    public function website()
    {
        $user = Auth::user();
        $guestId = session('guest_id');
        $guest = $guestId ? Guest::find($guestId) : null;

        if (!$guest || !$guest->hasSubmitted() && !$user) {
            return redirect()->route('welcome');
        }

        return view('website');
    }
}
