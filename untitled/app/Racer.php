<?php

namespace App;

require_once('../vendor/autoload.php');
class Racer extends Manager
{
    public $hobby = 'Racing';

    public function work()
    {
        echo 'i love racing';
        // TODO: Implement work() method.
    }
}