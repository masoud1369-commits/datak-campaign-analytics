# Datak · Campaign analytics that survive a page change

**[Live demo](https://masoud1369-commits.github.io/datak-campaign-analytics/)** · [فارسی](README.fa.md) · [Mobile screenshot](screens/mobile.png) · [Download demo](https://github.com/masoud1369-commits/datak-campaign-analytics/archive/HEAD.zip) · [Portfolio](https://github.com/masoud1369-commits/project-portfolio)

**Laravel · PHP** · [Laravel reporting route](laravel/routes.php) · [PHP preview](laravel/preview.php)

I kept page identity on each visit. The Laravel example validates dates, groups events by Tehran time and returns JSON or a streaming CSV. A replayed event counts once.

I built the entire [Datak website](https://datak.ir/) and its features, including [two browser games](https://datak.ir/game_club/). This repository focuses on one reporting decision.

The campaign destination can change on Monday. A report for Sunday must still refer to Sunday’s page. The reporting dashboard is internal.

![Demo: campaign totals, unique visitors and daily bars with a page switcher](screens/desktop.png)

*The screenshot shows this independent Persian demo with fictional data. The original application and its records are private.*

## What I built

I built page-level reporting in a **PHP and WordPress** campaign module. Visits retain the page identity captured at event time. The setting that decides what to track next is separate from the page and date filters used to read historical records.

The reporting workflow supports daily counts, distinct visitors and a spreadsheet export. Two visits by the same person count toward views but contribute just once to the audience for the selected window.

In [PageReport.php](PageReport.php), I filter by page and time before deduplicating event IDs. Two different events by one visitor count as two visits. The end time belongs to the next interval, so adjacent reports cannot both claim midnight.

### Project architecture

```mermaid
flowchart LR
    Config[Tracking selection] --> Event[Visit with page ID]
    Event --> Log[Page history]
    Log --> Scope[Page and date range]
    Scope --> Totals[Daily and distinct counts]
    Scope --> Export[Spreadsheet]
```

## Try the example

Extract the ZIP and open [index.html](index.html) in a browser. The demo runs offline and resets on reload. Switch to the previous page (صفحهٔ قبلی), choose 14 days and download the CSV. It contains only page 45. Returning to the current page restores page 72. This offline demo exports CSV instead of the application's XLSX.

**PHP 8.2+** · Run `php demo.php` for [PageReport.php](PageReport.php). Six input rows become three views from two visitors: one retry, another page and the exclusive upper time boundary are excluded.

[Browser logic](app.js) · [Styles](style.css) · [Masoud Moeini](https://github.com/masoud1369-commits)

## Run the companion example

Run the standalone PHP 8.2 preview from the repository root. For Laravel, copy this folder and the root PHP report into a Laravel app under `examples/campaign/`. Add `require base_path("examples/campaign/laravel/routes.php");` in `routes/web.php`. Then request `/campaign-demo/12?from=2026-01-01&days=3&format=csv`. The three days have 0, 2 and 1 visits.

```sh
php laravel/preview.php
php laravel/preview.php --csv
```
