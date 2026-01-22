<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Main Web Routes Loader
|--------------------------------------------------------------------------
| This file loads all frontend web routes
*/

foreach (glob(__DIR__ . '/web/*.php') as $routeFile) {
    require $routeFile;
}
