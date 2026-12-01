<?php

return [
    'client_id'     => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    // Kosongkan untuk memakai route('google.callback') otomatis.
    'redirect'      => env('GOOGLE_REDIRECT_URI'),
];
