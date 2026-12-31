<?php

use App\Filament\Resources\Cvs\CvResource;
use App\Models\Cv;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/cv-studio.php';

Route::get('/admin/cvs/{cv}/pdf', function (Cv $cv) {
    abort_unless(CvResource::canView($cv), 403);

    $path = $cv->pdf_path;

    $disk = Storage::disk('s3');

    abort_unless($path && $disk->exists($path), 404);

    return $disk->response($path, 'cv.pdf');
})
    ->middleware(['panel:admin', Authenticate::class])
    ->name('cvs.pdf');

Route::get('/admin/cvs/{cv}/preview', function (Cv $cv) {
    abort_unless(CvResource::canView($cv), 403);

    $path = $cv->preview_path;
    $disk = Storage::disk('s3');

    abort_unless($path && $disk->exists($path), 404);

    return $disk->response($path, 'preview.png');
})
    ->middleware(['panel:admin', Authenticate::class])
    ->name('cvs.preview');
