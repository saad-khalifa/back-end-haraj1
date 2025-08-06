<?php

use Illuminate\Support\Facades\Route;
use App\Events\MyEvent;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/broadcast', function () {
    event(new MyEvent('hello world'));
    return 'Event has been broadcast!';
});
