<?php

namespace PhpOffice\PhpSpreadsheet\Tests\Calculation\LookupRef;

use PhpOffice\PhpSpreadsheet\Calculation\LookupRef\XLookup;
use PhpOffice\PhpSpreadsheet\Calculation\LookupRef\XMatch;
use PhpOffice\PhpSpreadsheet\Calculation\Information\ExcelError;
use PHPUnit\Framework\TestCase;

class XLookupTest extends TestCase
{
    public function testExactMatch(): void
    {
        $lookup = [1, 2, 3];
        $return = ['a', 'b', 'c'];
        $result = XLookup::lookup(2, $lookup, $return);
        self::assertSame('b', $result);
    }

    public function testNotFoundWithDefault(): void
    {
        $lookup = [1, 2, 3];
        $return = ['a', 'b', 'c'];
        $result = XLookup::lookup(5, $lookup, $return);
        self::assertSame(ExcelError::NA(), $result);
    }

    public function testNotFoundWithIfNotFound(): void
    {
        $lookup = [1, 2, 3];
        $return = ['a', 'b', 'c'];
        $result = XLookup::lookup(5, $lookup, $return, 'missing');
        self::assertSame('missing', $result);
    }

    public function testMatchModeNextSmaller(): void
    {
        $lookup = [1, 3, 5];
        $return = ['a', 'b', 'c'];
        $result = XLookup::lookup(4, $lookup, $return, null, -1);
        // next smaller is 3 -> 'b'
        self::assertSame('b', $result);
    }

    public function testMatchModeNextLarger(): void
    {
        $lookup = [1, 3, 5];
        $return = ['a', 'b', 'c'];
        $result = XLookup::lookup(4, $lookup, $return, null, 1);
        // next larger is 5 -> 'c'
        self::assertSame('c', $result);
    }

    public function testWildcardMatch(): void
    {
        $lookup = ['foobar', 'bar'];
        $return = [1, 2];
        $result = XLookup::lookup('foo*', $lookup, $return, null, 2);
        self::assertSame(1, $result);
    }
}

class XMatchTest extends TestCase
{
    public function testExactMatch(): void
    {
        $lookup = [10, 20, 30];
        $result = XMatch::match(20, $lookup);
        self::assertSame(2, $result);
    }

    public function testWildcardMatch(): void
    {
        $lookup = ['a*', 'b'];
        $result = XMatch::match('apple', $lookup, 2);
        self::assertSame(1, $result);
    }

    public function testSearchModeReverse(): void
    {
        $lookup = [1, 2, 3];
        $result = XMatch::match(2, $lookup, 0, -1);
        // reversed order, position of 2 from end is 2
        self::assertSame(2, $result);
    }
}
?>