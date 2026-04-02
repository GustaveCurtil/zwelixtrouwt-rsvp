<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{


    public function dashboard()
    {
        $guests = Guest::whereNotNull('email')->orderBy('updated_at', 'desc')->get();

        return view('dashboard', ['guests' => $guests]);
    }
}
