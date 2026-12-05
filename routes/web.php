<?php

use App\Http\Controllers\EventDiscoveryController;
use Illuminate\Support\Facades\Route;

/*
| Route utama Agendain. Setiap modul memiliki file route sendiri
| agar kepemilikan kode jelas dan konflik merge berkurang.
*/

Route::get('/', [EventDiscoveryController::class, 'home'])->name('home');

require __DIR__ . '/auth.php';           // ND
require __DIR__ . '/organizations.php';  // ND
require __DIR__ . '/events.php';         // GN
require __DIR__ . '/tasks.php';          // QA
require __DIR__ . '/registrations.php';  // VR
