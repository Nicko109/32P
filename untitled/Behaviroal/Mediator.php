<?php
interface Mediator
{
    public function getPerformer();
}

abstract class Performer
{
    private string $name;

    /**
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function sayHello()
    {
        print_r('Hello');
    }

    public function work(): string
    {
       return $this->name . ' is working';
    }
}

class InfoBase
{
    public function printInfo(Performer $performer)
    {
        print_r($performer->work());
    }
}

class PerformerInfoBaseMediator implements Mediator
{
    private Performer $performer;
    private InfoBase $infoBase;

    /**
     * @param Performer $performer
     * @param InfoBase $infoBase
     */
    public function __construct(Performer $performer, InfoBase $infoBase)
    {
        $this->performer = $performer;
        $this->infoBase = $infoBase;
    }

    public function getPerformer()
    {
        $this->infoBase->printInfo($this->performer);

    }
}

class Developer extends Performer
{

}

$developer = new Developer('Nick');
$infoBase = new InfoBase();
$developerInfoBaseMediator = new PerformerInfoBaseMediator($developer, $infoBase);
$developerInfoBaseMediator->getPerformer();

