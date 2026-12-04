<?php
/**
 * buyle.id — Storage Symlink Fix Script
 * Bisa dijalankan via:
 *   - CLI: php public_html/fix_storage.php
 *   - Browser: https://buyle.id/fix_storage.php?key=buyleid2024fix
 */

$isCli = php_sapi_name() === 'cli';

if (!$isCli) {
    $SECRET_KEY = 'buyleid2024fix';
    if (!isset($_GET['key']) || $_GET['key'] !== $SECRET_KEY) {
        http_response_code(403);
        die('<b>403 Forbidden</b>');
    }
    echo '<pre style="font-family:monospace;padding:20px;">';
}

function out($msg) {
    echo $msg . "\n";
}

out("=== buyle.id Storage Symlink Fix ===\n");

// Resolve app root (one level up from public_html/)
$publicHtmlDir = __DIR__; // /home/.../domains/buyle.id/public_html/public_html
$appRoot       = dirname($publicHtmlDir); // /home/.../domains/buyle.id/public_html
$storageSrc    = $appRoot . '/storage/app/public';
$linkPath      = $publicHtmlDir . '/storage';

out("App Root    : $appRoot");
out("Storage Src : $storageSrc");
out("Link Path   : $linkPath\n");

// Ensure storage/app/public exists
if (!is_dir($storageSrc)) {
    out("Creating missing directory: $storageSrc");
    @mkdir($storageSrc, 0775, true);
}

// Remove existing link or directory
if (is_link($linkPath)) {
    $cur = readlink($linkPath);
    if ($cur === $storageSrc) {
        out("OK: Symlink already correct -> $storageSrc");
        goto done;
    }
    out("Removing wrong symlink (was -> $cur)");
    unlink($linkPath);
} elseif (is_dir($linkPath)) {
    out("Found real directory at $linkPath, removing...");
    // Remove recursively
    $cmd = 'rm -rf ' . escapeshellarg($linkPath);
    system($cmd, $ret);
    if ($ret !== 0) {
        out("ERROR: Could not remove directory. Try manually deleting $linkPath");
        exit(1);
    }
}

// Create symlink
if (symlink($storageSrc, $linkPath)) {
    out("OK: Symlink created -> $storageSrc");
} else {
    out("ERROR: symlink() failed. Trying system ln -s...");
    system("ln -s " . escapeshellarg($storageSrc) . " " . escapeshellarg($linkPath), $ret);
    if ($ret === 0) {
        out("OK: ln -s succeeded");
    } else {
        out("FAILED: Could not create symlink!");
        exit(1);
    }
}

done:
// Verify writable
$testFile = $storageSrc . '/.write_test';
if (@file_put_contents($testFile, 'ok') !== false) {
    @unlink($testFile);
    out("OK: Storage is writable");
}

// Sync public/images to public_html/images
$appImagesDir = $appRoot . '/public/images';
$publicHtmlImagesDir = $publicHtmlDir . '/images';
if (is_dir($appImagesDir)) {
    if (!is_dir($publicHtmlImagesDir)) {
        @mkdir($publicHtmlImagesDir, 0755, true);
    }
    foreach (scandir($appImagesDir) as $imgFile) {
        if ($imgFile !== '.' && $imgFile !== '..' && is_file($appImagesDir . '/' . $imgFile)) {
            @copy($appImagesDir . '/' . $imgFile, $publicHtmlImagesDir . '/' . $imgFile);
        }
    }
    out("OK: Synced public/images to public_html/images");
}

// Sync public/vendor to public_html/vendor (recursive, e.g. vendor/aos/)
$appVendorDir = $appRoot . '/public/vendor';
$publicHtmlVendorDir = $publicHtmlDir . '/vendor';
if (is_dir($appVendorDir)) {
    $it = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($appVendorDir, \FilesystemIterator::SKIP_DOTS),
        \RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $item) {
        $relPath = str_replace('\\', '/', $it->getSubPathName());
        $destPath = $publicHtmlVendorDir . '/' . $relPath;
        if ($item->isDir()) {
            if (!is_dir($destPath)) @mkdir($destPath, 0755, true);
        } else {
            @copy($item->getPathname(), $destPath);
        }
    }
    out("OK: Synced public/vendor to public_html/vendor");
}

// List files
out("\n--- Checking storage directories ---");
foreach (['settings', 'avatars', 'hero_slides', 'products'] as $dir) {
    $p = $storageSrc . '/' . $dir;
    if (is_dir($p)) {
        $files = array_diff(scandir($p), ['.', '..']);
        out("$dir/ : " . count($files) . " file(s)");
        if ($dir === 'products') {
            out("Sample products files: " . implode(', ', array_slice($files, 0, 10)));
        }
    } else {
        out("$dir/ : NOT FOUND");
    }
}

// Reset OPcache and clear compiled view files
out("\n--- Clearing view & OPcache cache ---");
if (function_exists('opcache_reset')) {
    if (@opcache_reset()) {
        out("OK: OPcache reset successfully");
    } else {
        out("NOTICE: opcache_reset() called");
    }
}
$viewsDir = $appRoot . '/storage/framework/views';
if (is_dir($viewsDir)) {
    $files = glob($viewsDir . '/*.php');
    $cnt = 0;
    if ($files) {
        foreach ($files as $f) {
            if (@unlink($f)) $cnt++;
        }
    }
    out("OK: Cleared $cnt compiled view file(s) from storage/framework/views");
}

out("\n=== Done! ===");

if (!$isCli) {
    echo '</pre>';
}
