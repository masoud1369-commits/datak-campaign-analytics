<?php

declare(strict_types=1);

use Showcase\Analytics\{PageReport, Visit};

require __DIR__ . '/PageReport.php';

$start = new DateTimeImmutable('2026-01-01T00:00:00+03:30');
$end = $start->modify('+2 days');
$report = new PageReport(72, $start, $end);
$visits = [
    new Visit('one', 72, 'alpha', $start),
    new Visit('one', 72, 'alpha', $start),
    new Visit('two', 72, 'alpha', $start->modify('+1 day')),
    new Visit('three', 72, 'beta', $start->modify('+1 hour')),
    new Visit('four', 45, 'gamma', $start),
    new Visit('five', 72, 'gamma', $end),
];

echo json_encode($report->summarize($visits), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
