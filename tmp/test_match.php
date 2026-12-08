<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Calculation\LookupRef\ExcelMatch;
$lookupArray = ['foobar','bar'];
$pos = ExcelMatch::MATCH('foo*', $lookupArray, ExcelMatch::MATCHTYPE_FIRST_VALUE);
var_export($pos);
?>