<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Order suggestion engine tuning
    |--------------------------------------------------------------------------
    |
    | velocity_window_days: how many trailing days of receipt history to
    | average daily sales over.
    | min_history_days: minimum distinct days with a sale in that window
    | before velocity-based forecasting is trusted; below this, suggestions
    | fall back to admin-configured min/max reorder rules.
    | lead_time_days: how many days of demand a suggested order should cover.
    |
    */

    'velocity_window_days' => env('INVENTORY_VELOCITY_WINDOW_DAYS', 30),
    'min_history_days' => env('INVENTORY_MIN_HISTORY_DAYS', 7),
    'lead_time_days' => env('INVENTORY_LEAD_TIME_DAYS', 7),

];
