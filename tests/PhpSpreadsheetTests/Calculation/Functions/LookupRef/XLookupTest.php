<?php

declare(strict_types=1);

namespace PhpOffice\PhpSpreadsheetTests\Calculation\Functions\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\Calculation;
use PHPUnit\Framework\Attributes\DataProvider;

class XLookupTest extends AllSetupTeardown
{
    #[DataProvider('providerXLOOKUP')]
    public function testXLOOKUP(mixed $expectedResult, mixed $lookupValue, mixed $lookupArray, mixed $returnArray, mixed $ifNotFound = null, int $matchMode = 0, int $searchMode = 1): void
    {
        $calculation = Calculation::getInstance();
        // Build formula string according to Excel syntax
        $toExcel = static function (mixed $value): string {
            if (is_array($value)) {
                $parts = [];
                foreach ($value as $v) {
                    if (is_string($v)) {
                        $parts[] = "\"$v\"";
                    } elseif (is_null($v)) {
                        $parts[] = '';
                    } else {
                        $parts[] = (string) $v;
                    }
                }
                return '{' . implode(',', $parts) . '}';
            }
            if (is_string($value)) {
                return "\"$value\"";
            }
            if (is_null($value)) {
                return '';
            }
            return (string) $value;
        };
        $lookupValStr = $toExcel($lookupValue);
        $lookupArrStr = $toExcel($lookupArray);
        $returnArrStr = $toExcel($returnArray);
        $formula = "=XLOOKUP($lookupValStr, $lookupArrStr, $returnArrStr";
        if ($ifNotFound !== null) {
            $formula .= ", $toExcel($ifNotFound)";
        }
        $formula .= ", $matchMode, $searchMode)";
        $result = $calculation->_calculateFormulaValue($formula);
        self::assertEquals($expectedResult, $result);
    }

    public static function providerXLOOKUP(): array
    {
        return require __DIR__.'/../../../../data/Calculation/LookupRef/XLOOKUP.php';
    }
}
?>