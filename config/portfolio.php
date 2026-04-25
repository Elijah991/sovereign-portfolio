<?php

$b64 = env('LINKEDIN_URL_B64');
$linkedinFromB64 = is_string($b64) && $b64 !== '' ? base64_decode($b64, true) : false;
$linkedinUrl = is_string($linkedinFromB64) && $linkedinFromB64 !== ''
    ? $linkedinFromB64
    : (is_string($p = env('LINKEDIN_PROFILE_URL')) && $p !== '' ? $p : null);

return [

    /*
    |--------------------------------------------------------------------------
    | Filament admin email allowlist
    |--------------------------------------------------------------------------
    |
    | Only this user may access the Filament panel. Set in .env as
    | FILAMENT_ALLOWED_EMAIL=you@example.com
    |
    | Create your first admin user (interactive), then log in at /admin:
    | php artisan make:filament-user
    |
    */
    'filament_admin_email' => env('FILAMENT_ALLOWED_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Default public theme (Site settings row, key: theme)
    |--------------------------------------------------------------------------
    */
    'theme_default' => env('THEME_DEFAULT', 'dark-indigo'),

    /*
    |--------------------------------------------------------------------------
    | Public LinkedIn profile URL
    |--------------------------------------------------------------------------
    |
    | Prefer LINKEDIN_URL_B64 (base64-encoded URL). Fallback: LINKEDIN_PROFILE_URL.
    |
    */
    'linkedin_profile_url' => $linkedinUrl,

    /*
    |--------------------------------------------------------------------------
    | Public GitHub profile URL (footer, etc.)
    |--------------------------------------------------------------------------
    */
    'github_profile_url' => is_string($g = env('GITHUB_PROFILE_URL')) && $g !== '' ? $g : null,

];
