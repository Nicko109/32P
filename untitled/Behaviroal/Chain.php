<?php

abstract class Handler
{
    private ?Handler $successor;

    /**
     * @param Handler $successor
     */
    public function __construct(?Handler $successor)
    {
        $this->successor = $successor;
    }

    final public function handle(TaskInterface $task)
    {
        $proceed = $this->processing($task);
        if ($proceed === null && $this->successor) {
            $proceed =  $this->successor->handle($task);

        }
        return $proceed;
    }

    abstract public function processing(TaskInterface $task);
}

interface TaskInterface
{
    public function getArray(): ?array;
}

class DevTask implements TaskInterface
{

    private array $arr = [1, 2, 3];
    public function getArray(): array
    {
        return $this->arr;
    }
}

class Jun extends Handler
{

    public function processing(TaskInterface $task): ?array
    {
        return null;
    }
}

class Mid extends Handler
{

    public function processing(TaskInterface $task): ?array
    {
        return null;
    }
}

class Senior extends Handler
{

    public function processing(TaskInterface $task): ?array
    {
        return $task->getArray();
    }
}

$task = new DevTask();
$senior = new Senior(null);
$mid = new Mid($senior);
$jun = new Jun($mid);
var_dump($jun->handle($task));
