<?php
$sqlFile = 'c:/xampp/htdocs/zensoltech_zen_laravel.sql';
if (!file_exists($sqlFile)) {
    echo "SQL dump file not found.\n";
    exit;
}

$content = file_get_contents($sqlFile);
$lines = explode("\n", $content);
foreach ($lines as $num => $line) {
    if (stripos($line, 'spline') !== false) {
        echo "Line " . ($num + 1) . ": " . substr(trim($line), 0, 500) . "\n";
    }
}
