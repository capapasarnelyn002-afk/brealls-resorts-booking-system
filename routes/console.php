<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:brealls', function () {
    $this->info('Brealls Resorts Lodge and Cottage Booking System');
});
