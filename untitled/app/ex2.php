<?php

namespace App;
//изменить уровень доступа всех свойств в классах с паблик на приват
//создать интерфейс, прописать в нем метод, симплементироваить его классу и в не м прописать реализацию
// создать трейт, в не мпрописать реализацию функции, использовать этот трейт классом
// использовать статическую функцию
abstract class Persons
{
    private $name;
    private $position;


    public function __construct($name, $position)
    {
        $this->name = $name;
        $this->position = $position;
    }


    public function getName()
    {
        return $this->name;
    }


    public function setName($name)
    {
        $this->name = $name;
    }


    public function getPosition()
    {
        return $this->position;
    }


    public function setPosition($position): void
    {
        $this->position = $position;
    }

}

class OutSource extends Persons
{
    private $tax;
    private $hour;

    public function __construct($name, $position, $tax, $hour)
    {
        parent::__construct($name, $position);
        $this->tax = $tax;
        $this->hour = $hour;

    }

        public function text()
    {
        echo $this->getPosition(). ' ' ;
        echo $this->getName();
        echo ' poluchaet ';

    }
    public function getCash()
    {
        return $this->tax * $this->hour;
    }

    public function text2()
    {
        echo ' russian rubles in a month and ';
    }

    public function getCashYear()
    {
        return $this->tax * $this->hour * 12;
    }

    public function text3()
    {
        echo ' in a year' . PHP_EOL;

    }
}

//class OutSourceDesigner extends OutSource
//{
//
//}
//
//class OutSourceDeveloper extends OutSource
//{
//
//}

class State extends Persons
{
    private $oklad;
    private $premia;

    public function __construct($name, $position, $oklad, $premia)
    {
        parent::__construct($name, $position);
        $this->oklad = $oklad;
        $this->premia = $premia;
    }

    public function txt()
    {
        echo $this->getPosition() . ' ' ;
        echo $this->getName();
        echo ' poluchaet ';

    }
    public function getMoney()
    {
        return $this->oklad * $this->premia;
    }

    public function txt2()
    {
        echo ' russian rubles in a month and ';
    }

    public function getMoneyYear()
    {
        return $this->oklad * $this->premia * 12;
    }

    public function txt3()
    {
        echo ' in a year' . PHP_EOL;

    }
}

//class StateDesigner extends State
//{
//
//}
//class StateDeveloper extends State
//{
//}

$StateDeveloper = new State('Vasil', 'StateDeveloper', 1000000, 1.3);
$StateDeveloper->txt();
echo $StateDeveloper->getMoney();
$StateDeveloper->txt2();
echo $StateDeveloper->getMoneyYear();
$StateDeveloper->txt3();

$StateDeveloper2 = new State('Ivan', 'StateDeveloper', 900000, 1.4);
$StateDeveloper->txt();
echo $StateDeveloper->getMoney();
$StateDeveloper->txt2();
echo $StateDeveloper->getMoneyYear();
$StateDeveloper->txt3();

$StateDesigner = new State('Julia', 'StateDesigner', 80000, 1.2);
$StateDesigner->txt();
echo $StateDesigner->getMoney();
$StateDesigner->txt2();
echo $StateDesigner->getMoneyYear();
$StateDesigner->txt3();

$OutSourceDesigner = new OutSource('Mary', 'OutSourceDesigner', 1000, 80);
$OutSourceDesigner->text();
echo $OutSourceDesigner->getCash();
$OutSourceDesigner->text2();
echo $OutSourceDesigner->getCashYear();
$OutSourceDesigner->text3();

$OutSourceDeveloper = new OutSource('Victor', 'OutsourceDeveloper', 2000, 80);
$OutSourceDeveloper->text();
echo $OutSourceDeveloper->getCash();
$OutSourceDeveloper->text2();
echo $OutSourceDeveloper->getCashYear();
$OutSourceDeveloper->text3();

Interface Total
{
    public static function month($team, $teamyear);
}
trait HasRest
{
    public static function month($team, $teamyear)
    {
        echo "вся команда за месяц получает $team рублей и $teamyear в год ";
    }
}



class Result implements Total
{
    use HasRest;

//    public static function month($team, $teamyear)
//    {
//        echo "вся команда за месяц получает $team рублей и $teamyear в год ";
//    }
}


$team = $OutSourceDeveloper->getCash() + $OutSourceDesigner->getCash() + $StateDeveloper->getMoney() + $StateDeveloper2->getMoney() + $StateDesigner->getMoney();
$teamyear = $team * 12;


Result::month($team,$teamyear);