<?php
/**
 * One-time installation helper for shared hosting.
 * Run this once by visiting: https://yourdomain.com/setup.php
 * DELETE IT IMMEDIATELY after it reports success.
 */

chdir(__DIR__);

if (! defined('FCPATH')) {
    define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
}

require realpath(FCPATH . 'app/Config/Paths.php') ?: FCPATH . 'app/Config/Paths.php';
$paths     = new Config\Paths();
$bootstrap = rtrim($paths->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';
$app       = require realpath($bootstrap) ?: $bootstrap;

echo '<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8">';
echo '<title>تثبيت المشروع</title>';
echo '<body style="font-family:sans-serif;max-width:700px;margin:40px auto;padding:20px;background:#f5f5f5">';
echo '<h1>🛠 تثبيت مدونة فضل محمد خير</h1>';

try {
    // Run migrations
    $migrations = \Config\Services::migrations();
    $migrations->latest();
    echo "<p style='color:green;font-size:18px'>✓ تم إنشاء الجداول</p>";

    // Run seeder
    $seeder = \Config\Database::seeder();
    $seeder->call('DefaultSeeder');
    echo "<p style='color:green;font-size:18px'>✓ تم إدخال البيانات الافتراضية</p>";

    echo "<div style='background:#dfd;border:2px solid #0a0;padding:20px;margin:20px 0;border-radius:8px'>";
    echo "<h2 style='color:green;margin:0'>✅ التثبيت ناجح</h2>";
    echo "<p style='font-size:18px;color:#c00;font-weight:bold'>⚠️ احذف هذا الملف (setup.php) الآن فوراً من File Manager!</p>";
    echo "<p><a href='/admin/login.html' style='display:inline-block;background:#1565C0;color:white;padding:12px 24px;text-decoration:none;border-radius:6px;font-size:16px'>🔐 افتح لوحة التحكم</a></p>";
    echo "<p><a href='/' style='display:inline-block;background:#666;color:white;padding:12px 24px;text-decoration:none;border-radius:6px;font-size:16px'>🏠 افتح الموقع</a></p>";
    echo "</div>";
} catch (\Throwable $e) {
    echo "<div style='background:#fee;border:2px solid #c00;padding:20px;margin:20px 0;border-radius:8px'>";
    echo "<h2 style='color:#c00;margin:0'>❌ خطأ في التثبيت</h2>";
    echo "<pre style='background:#fff;padding:15px;overflow:auto'>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "<p>راجع ملف <code>.env</code> وتأكد من بيانات قاعدة البيانات.</p>";
    echo "</div>";
}

echo '</body></html>';
