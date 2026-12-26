<?php
declare(strict_types=1);
require_once __DIR__ . '/Planner.php';

try {
    $input = json_decode(stream_get_contents(STDIN), false, 32, JSON_THROW_ON_ERROR);
    if (!is_array($input)) {
        throw new InvalidArgumentException('Expected a JSON array');
    }
    $jobs = [];
    foreach ($input as $i => $row) {
        if (!is_object($row) || !is_string($row->id ?? null) ||
            !is_int($row->start ?? null) || !is_int($row->end ?? null) ||
            !is_int($row->value ?? null)) {
            throw new InvalidArgumentException("Malformed booking at index $i");
        }
        $jobs[] = new Booking($row->id, $row->start, $row->end, $row->value);
    }
    echo json_encode((new Planner())->plan(...$jobs), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
} catch (InvalidArgumentException | JsonException $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(2);
}
