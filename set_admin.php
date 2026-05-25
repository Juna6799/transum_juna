<?php
require __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

// Update semua user menjadi admin untuk testing
DB::table('users')->update(['is_admin' => 1]);

echo "✅ Semua user sudah di-set sebagai admin\n";
