<?php

$credentials = env('ANALYTICS_CREDENTIALS_BASE64');

return [

    /*
     * The Google Analytics 4 property ID used to fetch the reports.
     */
    'property_id' => env('ANALYTICS_PROPERTY_ID'),

    /*
     * Path to the client secret json file. Take a look at the README of this package
     * to learn how to get this file. You can also pass the credentials as an array
     * instead of a file path.
     */
    'service_account_credentials_json' => $credentials
        ? json_decode(base64_decode($credentials), true)
        : storage_path('app/analytics/service-account-credentials.json'),

    /*
     * The amount of minutes the Google API responses will be cached.
     * Mantido baixo para o indicador de usuários online não ficar congelado;
     * os relatórios do dashboard têm cache próprio de 30 minutos.
     */
    'cache_lifetime_in_minutes' => 1,

    /*
     * Here you may configure the "store" that the underlying Google_Client will
     * use to store it's data.  You may also add extra parameters that will
     * be passed on setCacheConfig (see docs for google-api-php-client).
     *
     * Optional parameters: "lifetime", "prefix"
     */
    'cache' => [
        'store' => 'file',
    ],
];
