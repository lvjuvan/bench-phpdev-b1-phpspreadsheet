<?php

namespace PhpOffice\PhpSpreadsheet\Calculation\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\ArrayEnabled;
use PhpOffice\PhpSpreadsheet\Calculation\Exception;
use PhpOffice\PhpSpreadsheet\Calculation\Functions;
use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PhpOffice\PhpSpreadsheet\Shared\StringHelper;

class XMatch
{
    use ArrayEnabled;

    public static function match(
        mixed $lookupValue = null,
        mixed $lookupArray = null,
        int $matchMode = 0,
        int $searchMode = 1
    ): mixed {
        // If not enough arguments, behave like not yet implemented
        if ($lookupArray === null) {
            return Functions::NOT_YET_IMPLEMENTED;
        }
        // Flatten array
        $lookupArray = Functions::flattenArray($lookupArray);
        // Validate match/search modes
        if (!in_array($matchMode, [0, -1, 1, 2], true) || !in_array($searchMode, [1, -1, 2, -2], true)) {
            return ExcelError::VALUE();
        }
        // Determine order
        if ($searchMode === -1) {
            $lookupArray = array_reverse($lookupArray, true);
        }
        // Map matchMode to MATCH type
        $matchType = match ($matchMode) {
            -1 => ExcelMatch::MATCHTYPE_SMALLEST_VALUE,
            0 => ExcelMatch::MATCHTYPE_FIRST_VALUE,
            1 => ExcelMatch::MATCHTYPE_LARGEST_VALUE,
            default => ExcelMatch::MATCHTYPE_FIRST_VALUE,
        };
        $result = ExcelMatch::MATCH($lookupValue, $lookupArray, $matchType);
        if (is_string($result) && str_starts_with($result, '#')) {
            return $result;
        }
        // Adjust for reverse search
        if ($searchMode === -1) {
            $result = count($lookupArray) - $result + 1;
        }
        return $result;
    }
}
?>