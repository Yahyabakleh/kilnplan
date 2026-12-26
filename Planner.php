<?php
declare(strict_types=1);

final readonly class Booking
{
    public function __construct(
        public string $id, public int $start, public int $end, public int $value
    ) {
        if (trim($id) === '' || $start < 0 || $start >= $end || $end > 1440
            || $value < 1 || $value > 1000000) {
            throw new InvalidArgumentException("Invalid booking: $id");
        }
    }
}

final class Planner
{
    /** @return array{value:int, selected:list<string>, declined:list<string>} */
    public function plan(Booking ...$jobs): array
    {
        $jobs = array_values($jobs);
        $ids = array_column($jobs, 'id');
        if (count(array_unique($ids)) !== count($ids)) {
            throw new InvalidArgumentException('Duplicate booking ID');
        }
        usort($jobs, static fn(Booking $a, Booking $b) =>
            ($a->end <=> $b->end) ?: strcmp($a->id, $b->id));

        // best[k] is the maximum value among the first k finish-sorted jobs.
        $best = [0];
        $parent = [];
        $take = [];
        foreach ($jobs as $i => $job) {
            // Upper bound: how many earlier jobs finish by this start?
            $lo = 0;
            $hi = $i;
            while ($lo < $hi) {
                $mid = intdiv($lo + $hi, 2);
                if ($jobs[$mid]->end <= $job->start) {
                    $lo = $mid + 1;
                } else {
                    $hi = $mid;
                }
            }
            $candidate = $best[$lo] + $job->value;
            $take[$i] = $candidate > $best[$i];
            $parent[$i] = $take[$i] ? $lo : $i;
            $best[] = max($candidate, $best[$i]);
        }

        $chosen = [];
        for ($k = count($jobs); $k > 0; $k = $parent[$k - 1]) {
            if ($take[$k - 1]) {
                $chosen[] = $jobs[$k - 1]->id;
            }
        }
        $declined = array_values(array_diff($ids, $chosen));
        sort($declined, SORT_STRING);
        return ['value' => end($best), 'selected' => array_reverse($chosen), 'declined' => $declined];
    }
}
