<?php

/** @return array<int, array<int, mixed>> */
return [
    // Exact match returns position 3
    [3, 30, [10,20,30,40,50], 0, 1],
    // Not found returns #N/A
    ['#N/A', 99, [1,2,3,4], 0, 1],
    // Wildcard match (matchMode=2) returns position 2
    [2, "foo*", ["bar", "foobar", "baz"], 2, 1],
    // Exact or next smaller (matchMode=-1) with lookup 35 returns position 3 (30)
    [3, 35, [10,20,30,40,50], -1, 1],
    // Exact or next larger (matchMode=1) with lookup 35 returns position 4 (40)
    [4, 35, [10,20,30,40,50], 1, 1],
];
