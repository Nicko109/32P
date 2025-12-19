<?php

class PerformerList
{
    private array $list = [];
    private int $index = 0;

    /**
     * @return int
     */
    public function getIndex(): int
    {
        return $this->index;
    }

    /**
     * @param int $index
     */
    public function setIndex(int $index): void
    {
        $this->index = $index;
    }

    /**
     * @return array
     */
    public function getList(): array
    {
        return $this->list;
    }

    /**
     * @param array $list
     */
    public function setList(array $list): void
    {
        $this->list = $list;
    }

    public function getItem($key): ?Performer
    {
        if ($this->list[$key]) {
            return $this->list[$key];
        }
        return null;
    }

    public function next()
    {
        if ($this->index < count($this->list)) {
        $this->index++;
        }
    }

    public function prev()
    {
        if ($this->list !== 0) {
            $this->list--;
        }
    }

    public function getByIndex(): Performer
    {
        return $this->list[$this->index];
    }

}

class Performer
{

    private string $name;

    /**
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

}

$performer = new Performer('Boris');
$performer2 = new Performer('George');
$performer3 = new Performer('Marry');

$performerList = new PerformerList();
$performerList->setList([$performer, $performer2, $performer3]);
$performerList->next();
$performerList->next();


var_dump($performerList->getByIndex()->getName());
