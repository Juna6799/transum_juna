<?php

$basePath = __DIR__;

// Bootstrap Laravel
$app = require $basePath . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Set all users as admin
$updated = \Illuminate\Support\Facades\DB::table('users')->update(['is_admin' => 1]);

echo "✅ Updated $updated user(s) to admin status\n";
