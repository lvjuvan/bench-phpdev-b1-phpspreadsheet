<?php

declare(strict_types=1);

namespace PhpOffice\PhpSpreadsheetTests\Calculation\Functions\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\Calculation;
use PHPUnit\Framework\Attributes\DataProvider;

class XMatchTest extends AllSetupTeardown
{
    #[DataProvider('providerXMATCH')]
    public function testXMATCH(mixed $expectedResult, mixed $lookupValue, mixed $lookupArray, int $matchMode = 0, int $searchMode = 1): void
    {
        $calculation = Calculation::getInstance();
        $formula = "=XMATCH($lookupValue, $lookupArray, $matchMode, $searchMode)";
        $result = $calculation->_calculateFormulaValue($formula);
        self::assertEquals($expectedResult, $result);
    }

    public static function providerXMATCH(): array
    {
        return require __DIR__.'/../../../../data/Calculation/LookupRef/XMATCH.php';
    }
}
?>