<?php

class PerformerFacade
{
    private Developer $developer;
    private Designer $designer;

    /**
     * @param Developer $developer
     * @param Designer $designer
     */
    public function __construct(Developer $developer, Designer $designer)
    {
        $this->developer = $developer;
        $this->designer = $designer;
    }

    public function startWork()
    {
        $this->developer->startDevelop();
        $this->designer->startDesign();


    }

    public function stopWork()
    {
        $this->developer->stopDevelop();
        $this->designer->stopDesign();
    }
}

class Developer
{
    public function startDevelop()
    {
        print_r('start develop' . PHP_EOL);
    }

    public function stopDevelop()
    {
        print_r('stop develop' . PHP_EOL);
    }
}

class Designer
{
    public function startDesign()
    {
        print_r('start design' . PHP_EOL);
    }

    public function stopDesign()
    {
        print_r('stop design' . PHP_EOL);
    }
}

$developer = new Developer();
$designer = new Designer();
$performFacade = new PerformerFacade($developer, $designer);
$performFacade->startWork();
$performFacade->stopWork();