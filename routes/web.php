<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\CarController;
use App\Models\CarPhoto;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return redirect('/owners');
})->middleware(['auth'])->name('dashboard');

Route::get('/lang/{locale}', function ($locale) {

    if (in_array($locale, ['en', 'lt'])) {

        Session::put('locale', $locale);

    }

    return redirect()->back();

});

Route::middleware(['auth', 'locale'])->group(function () {

    Route::get('/owners', [OwnerController::class, 'index'])
        ->name('owners.index');

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/owners/create', [OwnerController::class, 'create'])
            ->name('owners.create');

        Route::post('/owners', [OwnerController::class, 'store'])
            ->name('owners.store');

        Route::get('/owners/{owner}/edit', [OwnerController::class, 'edit'])
            ->name('owners.edit');

        Route::put('/owners/{owner}', [OwnerController::class, 'update'])
            ->name('owners.update');

        Route::delete('/owners/{owner}', [OwnerController::class, 'destroy'])
            ->name('owners.destroy');

        Route::get('/cars/{car}/edit', [CarController::class, 'edit'])
            ->name('cars.edit');

        Route::put('/cars/{car}', [CarController::class, 'update'])
            ->name('cars.update');

        Route::delete('/car-photos/{photo}', function (CarPhoto $photo) {
            if ($photo->photo && Storage::disk('public')->exists($photo->photo)) {
                Storage::disk('public')->delete($photo->photo);
            }

            $photo->delete();

            return back();
        })->name('car-photos.destroy');
    });
});

require __DIR__.'/auth.php';
