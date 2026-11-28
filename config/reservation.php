<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Reservation Expiration Time
    |--------------------------------------------------------------------------
    |
    | This value determines the number of minutes a reservation can remain
    | in "wait for payment" status before it expires automatically.
    |
    */
    'expiration_minutes' => env('RESERVATION_EXPIRATION_MINUTES', 5),
    /*
    |--------------------------------------------------------------------------
    | Maximum Technicians Per Assignment
    |--------------------------------------------------------------------------
    |
    | This value determines the maximum number of technicians that will be
    | assigned to a single reservation. This helps prevent overwhelming
    | technicians with notifications and ensures fair distribution.
    |
    */
    'max_technicians_per_assignment' => env('RESERVATION_MAX_TECHNICIANS', 100),
];
