<?php

abstract class Performer
{
    public string $name;

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getPosition(): string
    {
        return $this->position;
    }

    /**
     * @param string $position
     */
    public function setPosition(string $position): void
    {
        $this->position = $position;
    }

    public string $position;

    /**
     * @param string $name
     * @param string $position
     */
    public function __construct(string $name, string $position)
    {
        $this->name = $name;
        $this->position = $position;
    }

    static public function allTotalSalaryByMonth($allSalary)
    {
        return 'Вся команда в месяц получила ' . ($allSalary) . ' рублей' . PHP_EOL;
    }

    static public function allTotalSalaryByYear($allSalary)
    {
        return 'Вся команда в месяц получила ' . ($allSalary*12) . ' рублей' . PHP_EOL;
    }
}

class PerformerOutsource extends Performer
{
    public float $hours;
    public float $tax;

    /**
     * @return float
     */
    public function getHours(): float
    {
        return $this->hours;
    }

    /**
     * @param float $hours
     */
    public function setHours(float $hours): void
    {
        $this->hours = $hours;
    }

    /**
     * @return int
     */
    public function getTax(): int
    {
        return $this->tax;
    }

    /**
     * @param int $tax
     */
    public function setTax(int $tax): void
    {
        $this->tax = $tax;
    }

    /**
     * @param float $hours
     * @param float $tax
     */
    public function __construct(float $hours, float $tax, string $name, string $position)
    {
        parent::__construct($name, $position);
        $this->hours = $hours;
        $this->tax = $tax;
    }
}


class PerformerNative extends Performer
{
    public float $salary;
    public float $bonus;

    /**
     * @return float
     */
    public function getSalary(): float
    {
        return $this->salary;
    }

    /**
     * @param float $salary
     */
    public function setSalary(float $salary): void
    {
        $this->salary = $salary;
    }

    /**
     * @return int
     */
    public function getBonus(): float
    {
        return $this->bonus;
    }

    /**
     * @param float $bonus
     */
    public function setBonus(float $bonus): void
    {
        $this->bonus = $bonus;
    }

    /**
     * @param float $salary
     * @param int $bonus
     */
    public function __construct(float $salary, float $bonus, string $name, string $position)
    {
        parent::__construct($name, $position);
        $this->salary = $salary;
        $this->bonus = $bonus;
    }
}


interface PerformerMethod
{
    public function getPositionStatus(): string;
    public function getSalaryByMonth(): float;
}


trait PerformerTotalSalary
{
    public function totalSalaryByMonth($person, $name, $salaryMonth)
    {
        return $person . ' ' . $name . ' получает в месяц ' . $salaryMonth . ' рублей.' . PHP_EOL;
    }

    public function totalSalaryByYear($person, $name, $salaryMonth)
    {
        return $person . ' ' . $name . ' получает в год ' . ($salaryMonth * 12) . ' рублей.' . PHP_EOL;
    }
}

class PerformerNativeDeveloper extends PerformerNative implements PerformerMethod
{

    use PerformerTotalSalary;

    public function getPositionStatus(): string
    {
        return "$this->position в Штате";
    }

    public function getSalaryByMonth(): float
    {
        return $this->salary * $this->bonus;
    }
}

class PerformerNativeDesigner extends PerformerNative implements PerformerMethod
{

    use PerformerTotalSalary;
    public function getPositionStatus(): string
    {
        return "$this->position в Штате";
    }

    public function getSalaryByMonth(): float
    {
        return $this->salary * $this->bonus;
    }
}

class PerformerOutsourceDeveloper extends PerformerOutsource implements PerformerMethod
{
    use PerformerTotalSalary;

    public function getPositionStatus(): string
    {
        return "$this->position на Аутсорсе";
    }

    public function getSalaryByMonth(): float
    {
        return $this->hours * $this->tax;
    }

}

class PerformerOutsourceDesigner extends PerformerOutsource implements PerformerMethod
{

    use PerformerTotalSalary;
    public function getPositionStatus(): string
    {
        return "$this->position на Аутсорсе";
    }

    public function getSalaryByMonth(): float
    {
        return $this->hours * $this->tax;
    }
}


$developerNative = new PerformerNativeDeveloper(100000, 1.3, 'Виктор', 'Разработчик');
$designerNative = new PerformerNativeDesigner(80000, 1.1, 'Мария', 'Дизайнер');
$developerOutsource = new PerformerOutsourceDeveloper(40, 2000, 'Андрей', 'Разработчик');
$designerOutsource = new PerformerOutsourceDesigner(40, 1800, 'Вероника', 'Дизайнер');

$salaryByMonthDeveloperNative = $developerNative->totalSalaryByMonth(
    $developerNative->getPositionStatus(),
    $developerNative->getName(),
    $developerNative->getSalaryByMonth()
);
$salaryByYearDeveloperNative = $developerNative->totalSalaryByYear(
    $developerNative->getPositionStatus(),
    $developerNative->getName(),
    $developerNative->getSalaryByMonth()
);
$salaryByMonthDesignerNative = $designerNative->totalSalaryByMonth(
    $designerNative->getPositionStatus(),
    $designerNative->getName(),
    $designerNative->getSalaryByMonth()
);
$salaryByYearDesignerNative = $designerNative->totalSalaryByYear(
    $designerNative->getPositionStatus(),
    $designerNative->getName(),
    $designerNative->getSalaryByMonth()
);

print_r($salaryByMonthDeveloperNative);
print_r($salaryByYearDeveloperNative);
print_r($salaryByMonthDesignerNative);
print_r($salaryByYearDesignerNative);

$salaryByMonthDeveloperOutsource = $developerOutsource->totalSalaryByMonth(
    $developerOutsource->getPositionStatus(),
    $developerOutsource->getName(),
    $developerOutsource->getSalaryByMonth()
);
$salaryByYearDeveloperOutsource = $developerOutsource->totalSalaryByYear(
    $developerOutsource->getPositionStatus(),
    $developerOutsource->getName(),
    $developerOutsource->getSalaryByMonth()
);

$salaryByMonthDesignerOutsource = $designerOutsource->totalSalaryByMonth(
    $designerOutsource->getPositionStatus(),
    $designerOutsource->getName(),
    $designerOutsource->getSalaryByMonth()
);
$salaryByYearDesignerOutsource = $designerOutsource->totalSalaryByYear(
    $designerOutsource->getPositionStatus(),
    $designerOutsource->getName(),
    $designerOutsource->getSalaryByMonth()
);
print_r($salaryByMonthDeveloperOutsource);
print_r($salaryByYearDeveloperOutsource);
print_r($salaryByMonthDesignerOutsource);
print_r($salaryByYearDesignerOutsource);

$allSalaryArray = [$developerNative->getSalaryByMonth(), $designerNative->getSalaryByMonth(), $developerOutsource->getSalaryByMonth(), $designerOutsource->getSalaryByMonth(), ];
$allSalary = array_sum($allSalaryArray);


print_r(Performer::allTotalSalaryByMonth($allSalary));
print_r(Performer::allTotalSalaryByYear($allSalary));



