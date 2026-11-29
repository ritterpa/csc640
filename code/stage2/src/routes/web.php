<?php

use Illuminate\Support\Facades\Route;

// Replaces the skeleton's welcome page with Stage 1's web pages. They are not
// kept here: run.sh and the Docker entrypoint copy index.html and assets/ from
// code/stage1/public into public/, so both stages serve the same files. The
// pages call the API at the relative path /api/v1, so loaded from this server
// they use Stage 2's API with no changes. "php artisan serve" serves assets/
// as static files itself; only "/" reaches Laravel (as NGINX's index does in Stage 1).
Route::get('/', fn () => response()->file(public_path('index.html')));
