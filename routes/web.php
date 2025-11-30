<?php

use App\Http\Controllers\EncryptedDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('encrypted-data.index');
});

Route::resource('encrypted-data', EncryptedDataController::class);

Route::get('/test-encryption', [EncryptedDataController::class, 'testEncryption']);