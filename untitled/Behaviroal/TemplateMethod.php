<?php

abstract class Task
{
    public function printSection()
    {
        $this->printHeader();
        $this->printBody();
        $this->printFooter();
        $this->printCustom();
    }

    private function printHeader()
    {
        print_r('Header' . PHP_EOL);
    }

    private function printBody()
    {
        print_r('Body' . PHP_EOL);
    }

    private function printFooter()
    {
        print_r('Footer' . PHP_EOL);
    }

   abstract protected function printCustom();
}

class DeveloperTask extends Task
{

    protected function printCustom()
    {
        print_r('for developer' . PHP_EOL);
    }
}

class DesignerTask extends Task
{

    protected function printCustom()
    {
        print_r('for designer' . PHP_EOL);
    }
}

$developerTask = new DeveloperTask();
$designerTask = new DesignerTask();
$developerTask->printSection();
$designerTask->printSection();