<?php

// ⚠️ HAPUS FILE INI SETELAH SETUP SELESAI
// Akses sekali saja di browser: https://hasanbisriandpartners.com/setup.php

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo '<pre style="font-family:monospace;background:#0a1628;color:#eeeeee;padding:2em;font-size:14px;">';
echo "═══════════════════════════════════\n";
echo "  HBP Website — Setup Script\n";
echo "═══════════════════════════════════\n\n";

// 1. Config cache
echo "▶ Running: config:cache\n";
$kernel->call('config:cache');
echo "✓ Done\n\n";

// 2. Route cache
echo "▶ Running: route:cache\n";
$kernel->call('route:cache');
echo "✓ Done\n\n";

// 3. Storage link
echo "▶ Running: storage:link\n";
$kernel->call('storage:link');
echo "✓ Done\n\n";

// 4. Migration (jalankan jika tabel belum ada)
echo "▶ Running: migrate --force\n";
$kernel->call('migrate', ['--force' => true]);
echo "✓ Done\n\n";

echo "═══════════════════════════════════\n";
echo "✅ Setup selesai!\n";
echo "⚠️  SEGERA HAPUS FILE setup.php ini!\n";
echo "═══════════════════════════════════\n";
echo '</pre>';
