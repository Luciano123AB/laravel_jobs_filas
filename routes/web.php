<?php

use App\Mail\PaymentEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    Auth::loginUsingId(2);

    return view('welcome');
});

Route::get('/payment', function () {

    $user = Auth::user();

    Mail::to($user->email, $user->name)->send(new PaymentEmail($user));
});