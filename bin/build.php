<?php

/**
 * Builds disposable-snapshot.json.gz from a newline-delimited domain list
 * (the export of EmailSherlock's verify_disposable_domain table).
 *
 * Usage: php bin/build.php <domains.txt> [version]
 *
 * Until the automated export job in the main application lands, releases
 * are built by exporting the table (SELECT domain FROM
 * verify_disposable_domain ORDER BY domain) and running this script.
 * The output follows the email-guard-disposable/1 format from
 * https://github.com/Emailsherlock1/email-guard-spec (section 9.1).
 */

declare(strict_types=1);

if (!isset($argv[1]) || !is_readable($argv[1])) {
    fwrite(STDERR, "Usage: php bin/build.php <domains.txt> [version]\n");
    exit(1);
}

$domains = [];
foreach (file($argv[1], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = strtolower(trim($line));
    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }
    $domains[$line] = true;
}
$domains = array_keys($domains);
sort($domains, SORT_STRING);

$snapshot = [
    'format' => 'email-guard-disposable/1',
    'version' => $argv[2] ?? date('Y.m.d'),
    'generated_at' => gmdate('Y-m-d\TH:i:s\Z'),
    'count' => count($domains),
    'domains' => $domains,
];

$target = __DIR__ . '/../disposable-snapshot.json.gz';
file_put_contents($target, gzencode(json_encode($snapshot, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES), 9));

printf("Wrote %s: %d domains, version %s, %.1f KB gzipped\n", $target, count($domains), $snapshot['version'], filesize($target) / 1024);
