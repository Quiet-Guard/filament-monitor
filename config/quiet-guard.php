<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Read key
    |--------------------------------------------------------------------------
    | Created in the settings of the project in Quiet Guard, with the "read"
    | use. The key that sends errors (MONITOR_KEY) cannot read. It stays on
    | the server: no page and no script ever receives it.
    */
    'key' => env('MONITOR_READ_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Server URL
    |--------------------------------------------------------------------------
    | Empty means the hosted service, https://quietguard.dev. Set it only for
    | a self-hosted server.
    */
    'url' => env('MONITOR_URL'),

];
