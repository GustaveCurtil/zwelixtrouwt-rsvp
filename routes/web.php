<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NavigationController::class, 'welcome'])->name('welcome');
Route::get('/rsvp', [NavigationController::class, 'rsvp'])->name('rsvp');
Route::get('/website', [NavigationController::class, 'website'])->name('website');
Route::get('/alreeds-aangemeld', [NavigationController::class, 'alreadySubmitted'])->name('already-submitted');

Route::get('/ja', [DashboardController::class, 'dashboard'])->name('ja');

Route::get('/speciale-uitnodiging-voor-jou', [InvitationController::class, 'invitation']);
Route::get('/een-uitnodiging-voor-een-trouwfeest', [InvitationController::class, 'invitation']);
Route::get('/feest-feest-feest-feest', [InvitationController::class, 'invitation']);

Route::post('/rsvp/antwoord', [GuestController::class, 'answer'])->name('answer');
Route::post('/rsvp/aanmelden', [GuestController::class, 'signin'])->name('signin');
Route::get('/vergeet-me', [GuestController::class, 'forgetGuest'])->name('forget');
Route::get('/nieuwe-gast', [GuestController::class, 'newGuest'])->name('new');

// Route::get('/lolilol', [UserController::class, 'createUsers']);
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');