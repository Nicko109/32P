<?php
namespace App;
require_once('../vendor/autoload.php');
//
//$str = 'Hello 100 world!';
//$res = str_replace('100','' ,$str );
//echo $res;

$manager = new Racer('Vik', 56);

echo $manager->getName();
$manager->work();