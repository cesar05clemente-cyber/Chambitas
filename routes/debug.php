<?php

use Illuminate\Support\Facades\Route;

Route::get('/debug/commit', function () {
    return 'Git Commit: ' . trim(shell_exec('git rev-parse HEAD'));
});
