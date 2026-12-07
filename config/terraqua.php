<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supported locales
    |--------------------------------------------------------------------------
    |
    | The L package ships Indonesian only. P1 adds English. Route prefixes and
    | the language switcher read this map, so adding a locale here is enough
    | to expose the prefix (content still needs a translation record).
    |
    */
    'locales' => [
        'id' => 'Indonesia',
        'en' => 'English',
    ],

    'default_locale' => 'id',

    'privacy_version' => 'v1',

    'inquiry_email' => env('TERRAQUA_INQUIRY_EMAIL'),

    'sla_defaults' => [
        'response_hours' => 24,
        'resolution_hours' => 168,
    ],

    'retention_days' => 365,
];
