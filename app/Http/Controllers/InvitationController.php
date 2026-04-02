<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
 public function invitation(Request $request)
    {
        $slug = $request->route()->uri();
        
        session(['invitation_slug' => $slug]);

        $guestId = session('guest_id');
        $guest = $guestId ? Guest::find($guestId) : null;

        if ($guest) {
            if ($guest->hasSubmitted()) {
                return redirect()->route('already-submitted');
            }
            $guest = Guest::updateOrCreate(
                ['id' => session($guestId),],
                ['invitation_slug' => $slug,]
            );
            session(['guest_id' => $guest->id]);
            return redirect()->route('welcome');
        }

        $guest = Guest::create([
            'invitation_slug' => $slug,
        ]);

        session(['guest_id' => $guest->id]);

        return redirect()->route('welcome');
    }


}
