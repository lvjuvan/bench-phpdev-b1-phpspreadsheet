<?php

namespace PhpOffice\PhpSpreadsheet\Calculation\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\ArrayEnabled;
use PhpOffice\PhpSpreadsheet\Calculation\Exception;
use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PhpOffice\PhpSpreadsheet\Shared\WildcardMatch;

/**
 * XMATCH implementation.
 *
 * Returns the relative position of the match within the lookup array.
 */
class XMatch extends LookupBase
{
    use ArrayEnabled;

    /**
     * XMATCH
     *
     * @param mixed $lookupValue The value to search for
     * @param mixed[] $lookupArray The lookup array (single row or column)
     * @param int $matchMode 0 exact, -1 exact or next smaller, 1 exact or next larger, 2 wildcard
     * @param int $searchMode 1 first-to-last, -1 last-to-first, 2 binary ascending, -2 binary descending
     *
     * @return int|float|string The 1‑based position of the match, or #N/A / #VALUE!
     */
    public static function lookup(
        mixed $lookupValue,
        $lookupArray,
        int $matchMode = 0,
        int $searchMode = 1
    ): mixed {
        try {
            self::validateLookupArray($lookupArray);
        } catch (Exception $e) {
            return $e->getMessage();
        }

        // Flatten to 1‑dimensional indexed array preserving order
        $lookupFlat = Functions::flattenArray($lookupArray);
        $size = count($lookupFlat);
        if ($size === 0) {
            return ExcelError::VALUE();
        }

        // Determine traversal order based on searchMode
        $indices = range(0, $size - 1);
        if ($searchMode === -1) {
            $indices = array_reverse($indices);
        } elseif (in_array($searchMode, [2, -2], true)) {
            // Binary search – only exact match supported for simplicity
            if ($matchMode !== 0) {
                return ExcelError::NA();
            }
            $ascending = $searchMode === 2;
            $low = 0;
            $high = $size - 1;
            while ($low <= $high) {
                $mid = intdiv($low + $high, 2);
                $midVal = $lookupFlat[$mid];
                if (is_string($midVal) && is_string($lookupValue)) {
                    $midCmp = strtolower($midVal);
                    $lookupCmp = strtolower((string) $lookupValue);
                    $cmp = $midCmp <=> $lookupCmp;
                } else {
                    $cmp = $midVal <=> $lookupValue;
                }
                if ($cmp === 0) {
                    // Positions are 1‑based
                    return $mid + 1;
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
            return ExcelError::NA();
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
                if ($matchMode === 0) {
                    break;
                }
            }
        }

        if ($foundIndex !== null) {
            // Return 1‑based position
            return $foundIndex + 1;
        }

        return ExcelError::NA();
    }
}
?>