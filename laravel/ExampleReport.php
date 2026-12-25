<?php

declare(strict_types=1);

namespace Showcase\Analytics;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

require_once dirname(__DIR__) . '/PageReport.php';

final class ExampleReport
{
    private const EVENTS = [
        ['a', 12, 'nora', '2026-01-01T21:00:00Z'],
        ['b', 12, 'nora', '2026-01-02T08:10:00Z'],
        ['b', 12, 'nora', '2026-01-02T08:10:00Z'],
        ['c', 12, 'reza', '2026-01-03T09:15:00Z'],
        ['d', 45, 'nora', '2026-01-04T10:15:00Z'],
        ['e', 45, 'mina', '2026-01-05T20:30:00Z'],
    ];

    public static function forPage(int $page, string $from, int $days): array
    {
        $zone = new DateTimeZone('Asia/Tehran');
        $start = DateTimeImmutable::createFromFormat('!Y-m-d', $from, $zone);
        if (!$start || $start->format('Y-m-d') !== $from || $days < 1 || $days > 31) {
            throw new InvalidArgumentException('Invalid report period');
        }
        $until = $start->modify("+$days days");
        $visits = array_map(
            static fn (array $row) => new Visit($row[0], $row[1], $row[2], new DateTimeImmutable($row[3])),
            self::EVENTS,
        );
        $summary = (new PageReport($page, $start, $until))->summarize($visits);
        $daily = [];
        for ($date = $start; $date < $until; $date = $date->modify('+1 day')) {
            $key = $date->format('Y-m-d');
            $daily[$key] = $summary['daily'][$key] ?? 0;
        }
        return ['page' => $page, 'timezone' => $zone->getName(), 'daily' => $daily] + $summary;
    }

    public static function writeCsv(array $report, $output): void
    {
        fputcsv($output, ['page', 'local_date', 'views'], ',', '"', '');
        foreach ($report['daily'] as $date => $views) {
            fputcsv($output, [$report['page'], $date, $views], ',', '"', '');
        }
    }
}
