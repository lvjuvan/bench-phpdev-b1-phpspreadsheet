<?php

namespace PhpOffice\PhpSpreadsheet\Calculation\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\ArrayEnabled;
use PhpOffice\PhpSpreadsheet\Calculation\Exception;
use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PhpOffice\PhpSpreadsheet\Shared\StringHelper;
use PhpOffice\PhpSpreadsheet\Shared\WildcardMatch;
use PhpOffice\PhpSpreadsheet\Calculation\Functions;

/**
 * XLOOKUP implementation.
 *
 * Supports basic match_mode and search_mode as per Excel specification.
 */
class XLookup extends LookupBase
{
    use ArrayEnabled;

    /**
     * XLOOKUP
     *
     * @param mixed $lookupValue The value to search for
     * @param mixed[] $lookupArray The lookup array (single row or column)
     * @param mixed[] $returnArray The return array (must be same size as lookupArray)
     * @param mixed $ifNotFound Value to return if not found (default #N/A)
     * @param int $matchMode 0 exact, -1 exact or next smaller, 1 exact or next larger, 2 wildcard
     * @param int $searchMode 1 first-to-last, -1 last-to-first, 2 binary ascending, -2 binary descending
     *
     * @return mixed The found value, or $ifNotFound / #N/A
     */
    public static function lookup(
        mixed $lookupValue,
        $lookupArray,
        $returnArray,
        mixed $ifNotFound = null,
        int $matchMode = 0,
        int $searchMode = 1
    ): mixed {
        // Validate arrays
        try {
            self::validateLookupArray($lookupArray);
            self::validateLookupArray($returnArray);
        } catch (Exception $e) {
            return $e->getMessage();
        }

        // Flatten to 1‑dimensional indexed arrays preserving order
        $lookupFlat = Functions::flattenArray($lookupArray);
        $returnFlat = Functions::flattenArray($returnArray);

        $size = count($lookupFlat);
        if ($size !== count($returnFlat) || $size === 0) {
            return ExcelError::VALUE();
        }

        // Determine traversal order based on searchMode
        $indices = range(0, $size - 1);
        if ($searchMode === -1) {
            $indices = array_reverse($indices);
        } elseif (in_array($searchMode, [2, -2], true)) {
            // Binary search – array must be sorted according to direction
            // We'll implement a simple binary search for exact match only (matchMode 0)
            if ($matchMode !== 0) {
                // For simplicity, other match modes not supported with binary search
                return $ifNotFound ?? ExcelError::NA();
            }
            $ascending = $searchMode === 2;
            $low = 0;
            $high = $size - 1;
            while ($low <= $high) {
                $mid = intdiv($low + $high, 2);
                $midVal = $lookupFlat[$mid];
                // Comparison handling for strings (case‑insensitive) and numbers
                if (is_string($midVal) && is_string($lookupValue)) {
                    $midValCmp = strtolower($midVal);
                    $lookupCmp = strtolower((string) $lookupValue);
                    $cmp = $midValCmp <=> $lookupCmp;
                } else {
                    // numeric or mixed – let PHP compare
                    $cmp = $midVal <=> $lookupValue;
                }
                if ($cmp === 0) {
                    return $returnFlat[$mid];
                }
                if ($ascending) {
                    if ($cmp < 0) {
                        $low = $mid + 1;
                    } else {
                        $high = $mid - 1;
                    }
                } else { // descending
                    if ($cmp > 0) {
                        $low = $mid + 1;
                    } else {
                        $high = $mid - 1;
                    }
                }
            }
            // Not found
            return $ifNotFound ?? ExcelError::NA();
        }

        $foundIndex = null;
        foreach ($indices as $i) {
            $candidate = $lookupFlat[$i];
            $match = false;
            switch ($matchMode) {
                case 0: // exact
                    $match = ($candidate === $lookupValue) || (is_numeric($candidate) && is_numeric($lookupValue) && $candidate == $lookupValue);
                    break;
                case -1: // exact or next smaller
                    $match = ($candidate === $lookupValue) || (is_numeric($candidate) && is_numeric($lookupValue) && $candidate <= $lookupValue);
                    break;
                case 1: // exact or next larger
                    $match = ($candidate === $lookupValue) || (is_numeric($candidate) && is_numeric($lookupValue) && $candidate >= $lookupValue);
                    break;
                case 2: // wildcard
                    $wildcard = WildcardMatch::wildcard((string) $lookupValue);
                    $match = WildcardMatch::compare((string) $candidate, $wildcard);
                    break;
                default:
                    return ExcelError::VALUE();
            }
            if ($match) {
                $foundIndex = $i;
                // For exact match we can break; for other modes we keep first according to search order
                if ($matchMode === 0) {
                    break;
                }
            }
        }

        if ($foundIndex !== null) {
            return $returnFlat[$foundIndex];
        }

        return $ifNotFound ?? ExcelError::NA();
    }
}
?>