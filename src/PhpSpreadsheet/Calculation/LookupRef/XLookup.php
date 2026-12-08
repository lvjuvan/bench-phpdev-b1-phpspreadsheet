<?php

namespace PhpOffice\PhpSpreadsheet\Calculation\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\ArrayEnabled;
use PhpOffice\PhpSpreadsheet\Calculation\Exception;
use PhpOffice\PhpSpreadsheet\Calculation\Functions;
use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PhpOffice\PhpSpreadsheet\Shared\StringHelper;

class XLookup
{
    use ArrayEnabled;

    /**
     * XLOOKUP implementation.
     * Supports vertical/horizontal 1‑D arrays.
     */
    public static function lookup(
        mixed $lookupValue = null,
        mixed $lookupArray = null,
        mixed $returnArray = null,
        mixed $ifNotFound = null,
        int $matchMode = 0,
        int $searchMode = 1
    ): mixed {
        // If not enough arguments, behave like not yet implemented
        if ($lookupArray === null || $returnArray === null) {
            return Functions::NOT_YET_IMPLEMENTED;
        }
        // Flatten arrays to 1‑D preserving order
        $lookupArray = Functions::flattenArray($lookupArray);
        $returnArray = Functions::flattenArray($returnArray);
        // Validate sizes
        if (count($lookupArray) !== count($returnArray)) {
            return ExcelError::VALUE();
        }
        // Validate match/search modes
        if (!in_array($matchMode, [0, -1, 1, 2], true) || !in_array($searchMode, [1, -1, 2, -2], true)) {
            return ExcelError::VALUE();
        }
        // Determine search order and indices
        $indices = array_keys($lookupArray);
        if ($searchMode === -1) {
            $lookupArray = array_reverse($lookupArray, true);
            $returnArray = array_reverse($returnArray, true);
            $indices = array_reverse($indices, true);
        }
        // Simple matching based on matchMode
        $foundIndex = null;
        if ($matchMode === 0) {
            // exact match (case‑insensitive for strings)
            foreach ($lookupArray as $i => $val) {
                if (is_string($val) && is_string($lookupValue)) {
                    if (strtolower($val) === strtolower($lookupValue)) {
                        $foundIndex = $i;
                        break;
                    }
                } elseif ($val === $lookupValue) {
                    $foundIndex = $i;
                    break;
                }
            }
        } elseif ($matchMode === 2) {
            // wildcard match using ExcelMatch which handles wildcards
            $pos = ExcelMatch::MATCH($lookupValue, $lookupArray, ExcelMatch::MATCHTYPE_FIRST_VALUE);
            $foundIndex = is_int($pos) ? $pos - 1 : null;
        } else {
            // -1 next smaller, 1 next larger
            foreach ($lookupArray as $i => $val) {
                if (!is_numeric($lookupValue) || !is_numeric($val)) {
                    continue;
                }
                if ($matchMode === -1 && $val <= $lookupValue) {
                    $foundIndex = $i;
                } elseif ($matchMode === 1 && $val >= $lookupValue) {
                    $foundIndex = $i;
                    break;
                }
            }
        }
        if ($foundIndex === null) {
            return $ifNotFound ?? ExcelError::NA();
        }
        return $returnArray[$indices[$foundIndex]] ?? ($ifNotFound ?? ExcelError::NA());
    }
}
?>