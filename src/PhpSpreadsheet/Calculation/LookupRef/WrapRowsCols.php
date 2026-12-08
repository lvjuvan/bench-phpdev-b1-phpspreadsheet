<?php

namespace PhpOffice\PhpSpreadsheet\Calculation\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PhpOffice\PhpSpreadsheet\Calculation\LookupRef\Matrix;

class WrapRowsCols
{
    /**
     * WRAPROWS implementation.
     */
    public static function wrapRows(mixed $vector, mixed $wrapCount, mixed $padWith = null): array|string
    {
        // Validate wrapCount
        if (!is_numeric($wrapCount)) {
            return ExcelError::NUM();
        }
        $wrapCount = (int) $wrapCount;
        if ($wrapCount < 1) {
            return ExcelError::NUM();
        }
        // Flatten vector to 1D array
        $flat = [];
        if (is_array($vector)) {
            // Determine if vector is a row or column vector
            if (Matrix::isRowVector($vector)) {
                $flat = array_values(reset($vector));
            } elseif (Matrix::isColumnVector($vector)) {
                $flat = array_column($vector, 0);
            } else {
                return ExcelError::VALUE();
            }
        } else {
            $flat[] = $vector;
        }
        // Pad default
        $pad = $padWith ?? ExcelError::NA();
        $result = [];
        $total = count($flat);
        for ($i = 0; $i < $total; $i += $wrapCount) {
            $slice = array_slice($flat, $i, $wrapCount);
            $len = count($slice);
            if ($len < $wrapCount) {
                $slice = array_pad($slice, $wrapCount, $pad);
            }
            $result[] = $slice;
        }
        return $result;
    }

    /**
     * WRAPCOLS implementation.
     */
    public static function wrapCols(mixed $vector, mixed $wrapCount, mixed $padWith = null): array|string
    {
        $rows = self::wrapRows($vector, $wrapCount, $padWith);
        if (is_string($rows)) {
            return $rows;
        }
        // Transpose rows to columns
        $transposed = [];
        foreach ($rows as $row) {
            foreach ($row as $colIndex => $value) {
                $transposed[$colIndex][] = $value;
            }
        }
        return $transposed;
    }
}
