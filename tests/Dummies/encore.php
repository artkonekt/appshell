<?php

declare(strict_types=1);

// The Trident layouts use the host application's encore() helper for the asset URLs.
// This stub lets the tests render those layouts.
if (!function_exists('encore')) {
    function encore(string $path): string
    {
        return $path;
    }
}
