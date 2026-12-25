<?php

declare(strict_types=1);

use Showcase\Analytics\ExampleReport;

require_once __DIR__ . '/ExampleReport.php';

$report = ExampleReport::forPage(12, '2026-01-01', 3);
if (($argv[1] ?? '') === '--csv') {
    ExampleReport::writeCsv($report, STDOUT);
} else {
    echo json_encode($report, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT), PHP_EOL;
}
