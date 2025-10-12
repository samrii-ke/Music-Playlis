<?php
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('complaints', function ($user) {
    return true;
});

Broadcast::channel('appointments', function ($user) {
    return true;
});
