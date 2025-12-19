<?php

namespace App;

class NativeDeveloper extends NativeWorker
{
use PaymantMonth, PaymantYear;
}

$nativeDeveloper1 = new NativeDeveloper('Иван', 'штатный', 'разработчик', 100000, 12);
$nativeDeveloper2 = new NativeDeveloper('Петр', 'штатный', 'разработчик', 100000, 12);
$mpm2 = PaymantMonth::month($nativeDeveloper2->getSalary(), $nativeDeveloper2->getHours());