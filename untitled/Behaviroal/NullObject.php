<?php

interface Performer
{
    public function work();
}

class ObjectManager
{
    private Performer $performer;

    /**
     * @param Performer $performer
     */
    public function __construct(Performer $performer)
    {
        $this->performer = $performer;
    }

    public function goWork()
    {
        $this->performer->work();
    }
}

class Developer implements Performer
{

    public function work()
    {
        print_r('Im Developing');
    }
}

class NullPerformer implements Performer
{

    public function work()
    {

    }
}

$developer = new Developer();
$nullDeveloper = new NullPerformer();
$objManager = new ObjectManager($nullDeveloper);
$objManager->goWork();
