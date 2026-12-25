<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Showcase\Analytics\ExampleReport;

require_once __DIR__ . '/ExampleReport.php';

Route::get('/campaign-demo/{page}', function (Request $request, string $page) {
    $filters = $request->validate([
        'from' => ['sometimes', 'date_format:Y-m-d'],
        'days' => ['sometimes', 'integer', 'between:1,31'],
        'format' => ['sometimes', 'in:json,csv'],
    ]);

    $report = ExampleReport::forPage(
        (int) $page,
        $filters['from'] ?? '2026-01-01',
        (int) ($filters['days'] ?? 7),
    );

    if (($filters['format'] ?? 'json') === 'csv') {
        return response()->streamDownload(
            static function () use ($report): void {
                $output = fopen('php://output', 'w');
                ExampleReport::writeCsv($report, $output);
                fclose($output);
            },
            "page-{$page}.csv",
            ['Content-Type' => 'text/csv; charset=UTF-8'],
        );
    }
    return response()->json($report);
})->whereIn('page', ['12', '45'])->name('campaign-demo.report');
