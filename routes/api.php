<?php

use App\Http\Controllers\IpLookupController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/ip-lookup/{ip}',
    [IpLookupController::class, 'lookup']
);
