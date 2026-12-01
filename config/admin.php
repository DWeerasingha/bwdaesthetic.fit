<?php

return [
    'path' => trim((string) env('ADMIN_PATH', 'dulen-admin-x7k2'), '/'),
    'email' => env('ADMIN_EMAIL', 'admin@bwdaesthetic.fit'),
    'password' => env('ADMIN_PASSWORD'),
    'client_start_number' => max(1, (int) env('CLIENT_START_NUMBER', 2)),
    'profile_disk' => env('ADMIN_PROFILE_DISK', 'public'),
    'profile_path' => trim((string) env('ADMIN_PROFILE_PATH', 'admin/profile'), '/'),
    'testimonials_path' => trim((string) env('TESTIMONIALS_PATH', 'testimonials'), '/'),
];
