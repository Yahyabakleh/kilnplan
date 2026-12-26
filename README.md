# KilnPlan
A PHP 8.2 scheduling engine for a fictional ceramics studio with one shared kiln. The largest individual booking can crowd out two smaller bookings worth more together.

## Try it
No Composer packages or database needed.

    php plan.php < demo.json
    php test.php

PowerShell users can run `Get-Content -Raw demo.json | php plan.php`.

| Request | Time | Priority points | Decision |
|---|---|---:|---|
| tiles | 08:00–13:00 | 90 | Decline |
| cups | 08:00–10:00 | 55 | Select |
| bowls | 10:00–13:00 | 60 | Select |
| glaze | 13:00–15:00 | 30 | Select |

The optimal plan scores **145**. Choosing tiles first would yield only 120.

## Contract
Each input object has a unique string id, integer start and end in minutes from midnight and an integer value from 1 to 1,000,000. Bookings must fit within one day. Include cooling time in the interval. Adjacent bookings are valid. Invalid requests exit with code 2 and a diagnostic on stderr.

## Engineering choices
The CLI handles JSON while the planner accepts immutable domain objects. Sort by finish time and ID, then binary-search for the compatible prefix. At each step, compare skipping the current booking against taking it plus that prefix's best score. Keep the existing plan on ties. Parent pointers reconstruct the selected IDs without copying schedules at every step.

Planning takes O(n log n) time and O(n) space. The tests compare 250 deterministic cases with independent exhaustive search, verify feasibility and check that reversing input does not change the result.

The model assumes fixed time slots and one kiln. It does not optimize temperatures or schedule multiple resources.
