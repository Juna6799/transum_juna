<?php
// Migration manual ke database
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

// Check jika kolom sudah ada
if (!Schema::hasColumn('users', 'is_admin')) {
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_admin')->default(false)->after('language');
    });
    echo "✅ Kolom is_admin berhasil ditambahkan\n";
} else {
    echo "⚠️ Kolom is_admin sudah ada\n";
}
