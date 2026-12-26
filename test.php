<?php
declare(strict_types=1);
require_once __DIR__ . '/Planner.php';

function check(bool $ok): void {
    if (!$ok) throw new RuntimeException('Failed check');
}

// Independent oracle: enumerate every feasible schedule for small instances.
function optimum(array $jobs, int $free = 0): int {
    $best = 0;
    foreach ($jobs as $job) {
        if ($job->start >= $free) {
            $best = max($best, $job->value + optimum($jobs, $job->end));
        }
    }
    return $best;
}

$planner = new Planner();
$a = new Booking('a', 0, 5, 10);
$b = new Booking('b', 0, 5, 10);
check($planner->plan($b, $a)['selected'] === ['a']);
try {
    $planner->plan($a, $a);
    check(false);
} catch (InvalidArgumentException) {}
mt_srand(42);
for ($case = 0; $case < 250; $case++) {
    $jobs = [];
    for ($i = 0; $i < $case % 10; $i++) {
        $start = mt_rand(0, 30);
        $jobs[] = new Booking("j$i", $start, $start + mt_rand(1, 12), mt_rand(1, 40));
    }
    $plan = $planner->plan(...$jobs);
    check($plan['value'] === optimum($jobs));
    check($plan === $planner->plan(...array_reverse($jobs)));
    $byId = array_column($jobs, null, 'id');
    $free = $sum = 0;
    foreach ($plan['selected'] as $id) {
        check($byId[$id]->start >= $free);
        $free = $byId[$id]->end;
        $sum += $byId[$id]->value;
    }
    check($sum === $plan['value']);
}
echo "250 oracle comparisons, tie and duplicate tests passed.", PHP_EOL;
