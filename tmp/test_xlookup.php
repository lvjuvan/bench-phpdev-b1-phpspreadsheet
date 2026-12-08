<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Calculation\LookupRef\XLookup;
$lookup = ['foobar','bar'];
$return = [1,2];
$res = XLookup::lookup('foo*', $lookup, $return, null, 2);
var_export($res);
?>