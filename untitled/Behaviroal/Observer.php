<?php

class Performer implements SplSubject
{

    private SplObjectStorage $observers;
    private string $name = '';

    public function __construct()
    {
        $this->observers = new SplObjectStorage();
    }

    public function attach(SplObserver $observer)
    {
        $this->observers->attach($observer);
    }

    public function detach(SplObserver $observer)
    {
        $this->observers->detach($observer);
    }

    public function changeName($name)
    {
        $this->name = $name;
        $this->notify();
    }


    public function notify()
    {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }
}

class PerformerObserver implements SplObserver
{

    private array $performers = [];

    public function update(SplSubject $subject)
    {
        $this->performers[] = clone $subject;
    }

    /**
     * @return array
     */
    public function getPerformers(): array
    {
        return $this->performers;
    }
}

$observer = new PerformerObserver();
$performer = new Performer();
$performer->attach($observer);
$performer->changeName('Boris');
$performer->changeName('Key');
$performer->changeName('Bob');

var_dump($observer->getPerformers());
var_dump(count($observer->getPerformers()));
