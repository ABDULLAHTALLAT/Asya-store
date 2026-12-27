<?php

namespace App\Http\Controllers;

// Serves uploaded product photos straight from storage, so they show up even when
// `php artisan storage:link` was never run on the server.
class MediaController extends Controller
{
    public function product(string $file)
    {
        $path = storage_path('app/public/products/'.$file); // $file is limited to safe characters by the route

        abort_unless(is_file($path), 404);

        return response()->file($path, ['Cache-Control' => 'public, max-age=2592000']);
    }
}
