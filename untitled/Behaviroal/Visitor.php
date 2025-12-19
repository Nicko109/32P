<?php

interface PerformerVisitor
{
    public function visitDeveloper(Performer $performer);
    public function visitDesigner(Performer $performer);

}

class RecorderVisitor implements PerformerVisitor
{
    private array $visited = [];

    public function visitDeveloper(Performer $developer)
    {
        $this->visited[] = $developer;
    }

    public function visitDesigner(Performer $designer)
    {
        $this->visited[] = $designer;
    }

    /**
     * @return array
     */
    public function getVisited(): array
    {
        return $this->visited;
    }

}

interface Performer
{
    public function work();
    public function accept(PerformerVisitor $visitor);
}

class Developer implements Performer
{

    public function work()
    {
        print_r('developer is working');
    }

    public function accept(PerformerVisitor $visitor)
    {
        $visitor->visitDeveloper($this);
    }
}

class Designer implements Performer
{

    public function work()
    {
        print_r('designer is working');
    }

    public function accept(PerformerVisitor $visitor)
    {
        $visitor->visitDesigner($this);
    }
}

$visitor = new RecorderVisitor();
$developer = new Developer();
$designer = new Designer();

$developer->accept($visitor);
$designer->accept($visitor);

var_dump($visitor->getVisited());

foreach ($visitor->getVisited() as $worker) {
    $worker->work();
}