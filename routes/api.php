<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

// Sanctum authentifie chaque appel ; les contributions appliquent ensuite les permissions can:.
Route::middleware(['auth:sanctum'])->group(function (): void {
    require __DIR__.'/api_membre3.php';
    require __DIR__.'/api_membre5.php';
});
