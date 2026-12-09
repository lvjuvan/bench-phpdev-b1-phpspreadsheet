<?php

/** @return array<int, array<int, mixed>> */
return [
    // Simple exact match
    [
        42,
        42,
        [10, 20, 30, 42, 50],
        ["a", "b", "c", 42, "e"],
        null,
        0,
        1,
    ],
    // Not found with default #N/A
    ['#N/A', 99, [1,2,3], ["x","y","z"], null, 0, 1],
    // Not found with custom if_not_found
    ['Missing', 99, [1,2,3], ["x","y","z"], 'Missing', 0, 1],
    // Wildcard match (matchMode=2)
    ["found", "foo*", ["foo1", "bar", "baz"], ["found", "no", "no"], null, 2, 1],
];
