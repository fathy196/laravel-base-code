<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    $basePath = __DIR__.'/api/v1';

    if (file_exists($basePath)) {
        $directory = new RecursiveDirectoryIterator($basePath);
        $iterator = new RecursiveIteratorIterator($directory);

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $filePath = $file->getPathname();

                // Get path relative to routes/api/v1
                $relativePath = str_replace($basePath.DIRECTORY_SEPARATOR, '', $filePath);
                $dirPath = dirname($relativePath);

                if ($dirPath !== '.') {
                    // Convert backslashes (Windows) to forward slashes for URLs
                    $prefix = str_replace(DIRECTORY_SEPARATOR, '/', $dirPath);

                    Route::prefix($prefix)->group(function () use ($filePath) {
                        require $filePath;
                    });
                } else {
                    // File is directly in routes/api/v1
                    require $filePath;
                }
            }
        }
    }
});

$broadcastingAuthHandler = function (Request $request) {
    $channelName = (string) $request->input('channel_name');
    $guard = 'api';
    if (str_contains($channelName, 'Admin') || str_contains($channelName, 'admin')) {
        $guard = 'admin';
    }

    $user = auth($guard)->user();
    if (! $user) {
        foreach (['admin', 'api'] as $fallbackGuard) {
            if ($u = auth($fallbackGuard)->user()) {
                $user = $u;
                $guard = $fallbackGuard;
                break;
            }
        }
    }

    if (! $user) {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }

    auth()->shouldUse($guard);
    $request->setUserResolver(fn ($g = null) => $g ? auth($g)->user() : $user);
    require base_path('routes/channels.php');

    return Broadcast::auth($request);
};

Route::post('/v1/broadcasting/auth', $broadcastingAuthHandler);
Route::post('/broadcasting/auth', $broadcastingAuthHandler);
