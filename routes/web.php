<?php

use App\Jobs\PaymentJob;
use App\Jobs\TesteJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    Auth::loginUsingId(2);

    return view('welcome');
});

Route::get('/payment', function () {

    $user = Auth::user();
    
    PaymentJob::dispatch($user)->delay(now()->addSeconds(10))->onQueue('payments');
    TesteJob::dispatch();
});