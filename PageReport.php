<?php

declare(strict_types=1);

namespace Showcase\Analytics;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class Visit
{
    public function __construct(
        public string $event,
        public int $page,
        public string $visitor,
        public DateTimeImmutable $at,
    ) {
        if ($event === '' || $visitor === '' || $page < 1) {
            throw new InvalidArgumentException('Missing visit identity');
        }
    }
}

final readonly class PageReport
{
    public function __construct(
        public int $page,
        public DateTimeImmutable $start,
        public DateTimeImmutable $until,
    ) {
        if ($page < 1 || $start >= $until) {
            throw new InvalidArgumentException('Expected a page and a non-empty time window');
        }
    }

    public function summarize(iterable $visits): array
    {
        $events = $visitors = $daily = [];
        foreach ($visits as $visit) {
            if ($visit->page !== $this->page || $visit->at < $this->start || $visit->at >= $this->until) {
                continue;
            }
            if (isset($events[$visit->event])) {
                continue;
            }
            $events[$visit->event] = true;
            $visitors[$visit->visitor] = true;
            $day = $visit->at->setTimezone($this->start->getTimezone())->format('Y-m-d');
            $daily[$day] = ($daily[$day] ?? 0) + 1;
        }
        ksort($daily);
        return ['views' => count($events), 'unique' => count($visitors), 'daily' => $daily];
    }
}
