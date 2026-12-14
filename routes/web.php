<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Redirect('http://localhost:8000/admin');;
});
