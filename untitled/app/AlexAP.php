<?php
//
//trait Cash
//{
//    public static function cash($a,$b)
//    {
//        return $a * $b;
//    }
//    public static function cashYear($a)
//    {
//        return $a * 12;
//    }
//}
//
//interface CashResult
//{
//    public function cashResult($cashMonth, $cashYear);
//}
//
//abstract class Workers
//{
//    use Cash;
//
//    private string $name;
//    private string $position;
//
//    /**
//     * @param string $name
//     * @param string $position
//     */
//    public function __construct(string $name, string $position)
//    {
//        $this->name = $name;
//        $this->position = $position;
//    }
//
//    /**
//     * @return string
//     */
//    public function getName(): string
//    {
//        return $this->name;
//    }
//
//    /**
//     * @param string $name
//     */
//    public function setName(string $name): void
//    {
//        $this->name = $name;
//    }
//
//    /**
//     * @return string
//     */
//    public function getPosition(): string
//    {
//        return $this->position;
//    }
//
//    /**
//     * @param string $position
//     */
//    public function setPosition(string $position): void
//    {
//        $this->position = $position;
//    }
//
//    public static function cashCommandResult($commandResultMons, $commandResultUear)
//    {
//        echo "Вся команда заработала за месяц $commandResultMons рублей, а за год $commandResultUear рублей";
//    }
//}
//
//class NativeWorkers extends Workers
//{
//    private int $salary;
//    private float $bonus;
//
//    /**
//     * @param int $salary
//     * @param float $bonus
//     */
//    public function __construct(int $salary, float $bonus, string $name, string $position)
//    {
//        parent::__construct($name, $position);
//        $this->salary = $salary;
//        $this->bonus = $bonus;
//    }
//
//    /**
//     * @return int
//     */
//    public function getSalary(): int
//    {
//        return $this->salary;
//    }
//
//    /**
//     * @param int $salary
//     */
//    public function setSalary(int $salary): void
//    {
//        $this->salary = $salary;
//    }
//
//    /**
//     * @return float
//     */
//    public function getBonus(): float
//    {
//        return $this->bonus;
//    }
//
//    /**
//     * @param float $bonus
//     */
//    public function setBonus(float $bonus): void
//    {
//        $this->bonus = $bonus;
//    }
//
//
//}
//
//class OutSourceWorkers extends Workers
//{
//    private int $tax;
//    private float $hours;
//
//    /**
//     * @param int $tax
//     * @param float $bonus
//     */
//    public function __construct(int $tax, float $hours, string $name, string $position)
//    {
//        parent::__construct($name, $position);
//        $this->tax = $tax;
//        $this->hours = $hours;
//    }
//
//    /**
//     * @return int
//     */
//    public function getTax(): int
//    {
//        return $this->tax;
//    }
//
//    /**
//     * @param int tax
//     */
//    public function setTax(int $tax): void
//    {
//        $this->tax = $tax;
//    }
//
//    /**
//     * @return float
//     */
//    public function getHours(): float
//    {
//        return $this->hours;
//    }
//
//    /**
//     * @param float $hours
//     */
//    public function setHours(float $hours): void
//    {
//        $this->hours = $hours;
//    }
//
//
//}
//
//class NativeDeveloper extends NativeWorkers implements CashResult
//{
//
//    public function cashResult($cashMonth, $cashYear)
//    {
//        $title = $this->getName();
//        $posit = $this->getPosition();
//
//       echo "Сотрудник $title $posit за месяц получил $cashMonth рублей, а за год $cashYear рублей" . PHP_EOL;
//    }
//}
//
//class NativeDesigner extends NativeWorkers implements CashResult
//{
//    public function cashResult($cashMonth, $cashYear)
//    {
//        $title = $this->getName();
//        $posit = $this->getPosition();
//
//        echo "Сотрудник $title $posit за месяц получил $cashMonth рублей, а за год $cashYear рублей" . PHP_EOL;
//    }
//}
//
//class OutSourceDeveloper extends OutSourceWorkers implements CashResult
//{
//    public function cashResult($cashMonth, $cashYear)
//    {
//        $title = $this->getName();
//        $posit = $this->getPosition();
//
//        echo "Сотрудник $title $posit за месяц получил $cashMonth рублей, а за год $cashYear рублей" . PHP_EOL;
//    }
//}
//
//class OutSourceDesigner extends OutSourceWorkers implements CashResult
//{
//    public function cashResult($cashMonth, $cashYear)
//    {
//        $title = $this->getName();
//        $posit = $this->getPosition();
//
//        echo "Сотрудник $title $posit за месяц получил $cashMonth рублей, а за год $cashYear рублей" . PHP_EOL;
//    }
//}
//
//
//$nativeDeveloper = new NativeDeveloper(100000, 1.2, 'Вова', 'штатный разработчик');
//$cashMonth1 = NativeDeveloper::cash($nativeDeveloper->getSalary(), $nativeDeveloper->getBonus());
//
//$cashYear = NativeDeveloper::cashYear($cashMonth1);
//$nativeDeveloper->cashResult($cashMonth1, $cashYear);
//
//
//
//$nativeDeveloper2 = new NativeDeveloper(110000, 1.2, 'Александр', 'штатный разработчик');
//$cashMonth2 = NativeDeveloper::cash($nativeDeveloper2->getSalary(), $nativeDeveloper2->getBonus());
//
//$cashYear = NativeDeveloper::cashYear($cashMonth2);
//$nativeDeveloper2->cashResult($cashMonth2, $cashYear);
//
//$nativeDesigner = new NativeDesigner(80000, 1.3, 'Григорий', 'штатный дизайнер');
//$cashMonth3 = NativeDesigner::cash($nativeDesigner->getSalary(), $nativeDesigner->getBonus());
//
//$cashYear = NativeDesigner::cashYear($cashMonth3);
//$nativeDesigner->cashResult($cashMonth3, $cashYear);
//
//$outsourceDesigner = new OutSourceDesigner(2000,60,'Виктория', 'дизайнер на аутсорсе');
//$cashMonth4 = OutSourceDesigner::cash($outsourceDesigner->getTax(), $outsourceDesigner->getHours());
//
//$cashYear = OutSourceDesigner::cashYear($cashMonth4);
//$outsourceDesigner->cashResult($cashMonth4, $cashYear);
//
//$outsourceDeveloper = new OutSourceDeveloper(1000,50,'Максим', 'разработчик на аутсорсе');
//$cashMonth5 = OutSourceDeveloper::cash($outsourceDeveloper->getTax(), $outsourceDeveloper->getHours());
//
//$cashYear = OutSourceDeveloper::cashYear($cashMonth5);
//$outsourceDeveloper->cashResult($cashMonth5, $cashYear);
//
//$commandResultMons = [$cashMonth1, $cashMonth2, $cashMonth3, $cashMonth4, $cashMonth5];
//$commandResultMonsMoney = array_sum( $commandResultMons);
//$commandResultUear = $commandResultMonsMoney * 12;
//
//
//Workers::cashCommandResult($commandResultMonsMoney, $commandResultUear);