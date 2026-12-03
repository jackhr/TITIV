<?php

declare(strict_types=1);

/*
 * One-off: fill villa_photos from the photos already in public/uploads/villas/<slug>/1500/,
 * in file-name order (the order the site used before), so the site looks the same after the switch.
 * Safe to run again: photos already in the table are skipped; new files are added at the end.
 *
 *   php app/bin/import-villa-photos.php [--dry-run]
 */

if (PHP_SAPI !== 'cli') {   // command line only, never over the web
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/bootstrap.php';

use Core\Db;

$dryRun = in_array('--dry-run', $argv, true);
$total = 0;

foreach (villas_all() as $villa) {
    $dir = villa_photo_dir($villa) . '/1500';
    if (!is_dir($dir)) {
        echo "{$villa['name']}: no folder at $dir — skipped\n";
        continue;
    }
    $files = array_values(array_filter(scandir($dir) ?: [], static fn (string $f): bool => $f[0] !== '.' && is_file("$dir/$f")));
    $known = array_column(Db::all('SELECT filename FROM villa_photos WHERE villa_id = ?', [(int) $villa['id']]), 'filename', 'filename');
    $order = (int) Db::value('SELECT COALESCE(MAX(sort_order), 0) FROM villa_photos WHERE villa_id = ?', [(int) $villa['id']]);

    $added = 0;
    foreach ($files as $file) {
        if (isset($known[$file])) {
            continue;
        }
        $order += 10;
        $added++;
        if (!$dryRun) {
            Db::exec(
                'INSERT INTO villa_photos (villa_id, filename, sort_order, alt, created_at) VALUES (?, ?, ?, ?, ?)',
                [(int) $villa['id'], $file, $order, '', date('Y-m-d H:i:s')]
            );
        }
    }
    $total += $added;
    echo "{$villa['name']}: " . count($files) . " file(s), $added " . ($dryRun ? 'would be ' : '') . "added\n";
}

echo ($dryRun ? 'Dry run: ' : '') . "$total photo(s) added.\n";
