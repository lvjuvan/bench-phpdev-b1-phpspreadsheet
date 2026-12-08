<?php

declare(strict_types=1);

namespace PhpOffice\PhpSpreadsheetTests\Calculation\Functions\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\Calculation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;

class WrapRowsColsTest extends AllSetupTeardown
{
    public static function testWrapRows(): void
    {
        $spreadsheet = new Spreadsheet();
        Calculation::getInstance($spreadsheet)->setInstanceArrayReturnType(Calculation::RETURN_ARRAY_AS_ARRAY);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', '=WRAPROWS({1,2,3,4,5},2)');
        $expected = [[1,2],[3,4],[5,ExcelError::NA()]];
        self::assertSame($expected, $sheet->getCell('A1')->getCalculatedValue());
        $spreadsheet->disconnectWorksheets();
    }

    public static function testWrapRowsPad(): void
    {
        $spreadsheet = new Spreadsheet();
        Calculation::getInstance($spreadsheet)->setInstanceArrayReturnType(Calculation::RETURN_ARRAY_AS_ARRAY);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', "=WRAPROWS({1,2,3},2,\"X\")");
        $expected = [[1,2],[3,'X']];
        self::assertSame($expected, $sheet->getCell('A1')->getCalculatedValue());
        $spreadsheet->disconnectWorksheets();
    }

    public static function testWrapCols(): void
    {
        $spreadsheet = new Spreadsheet();
        Calculation::getInstance($spreadsheet)->setInstanceArrayReturnType(Calculation::RETURN_ARRAY_AS_ARRAY);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', '=WRAPCOLS({1,2,3,4,5},2)');
        $expected = [[1,3,5],[2,4,ExcelError::NA()]];
        self::assertSame($expected, $sheet->getCell('A1')->getCalculatedValue());
        $spreadsheet->disconnectWorksheets();
    }
}
