<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Portfolio Data Driver
    |--------------------------------------------------------------------------
    |
    | Primary data source for the portfolio. Defaults to 'mysql' via Eloquent.
    | Kept decoupled behind PortfolioRepositoryInterface so a 'firebase'
    | driver can be bound in AppServiceProvider without changing controllers.
    |
    */
    'driver' => env('PORTFOLIO_DATA_DRIVER', 'mysql'),

    'admin' => [
        'name' => env('PORTFOLIO_ADMIN_NAME', 'Hari Singh Thagunna'),
        'email' => env('PORTFOLIO_ADMIN_EMAIL', 'admin@harithagunna.com'),
        'password' => env('PORTFOLIO_ADMIN_PASSWORD', 'HariAdmin@2026!'),
    ],
];
