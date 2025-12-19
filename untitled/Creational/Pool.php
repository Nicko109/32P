<?php
//Используется как хранилище, но при ситуации когда обьекта в массиве нет он его создаст
//И перекидывает их 1-го массив в другой при завершении цикла работ
class StudentPool
{
    private array $freeStudents = [];

    /**
     * @return array
     */
    public function getFreeStudents(): array
    {
        return $this->freeStudents;
    }

    /**
     * @param array $freeStudents
     */
    public function setFreeStudents(array $freeStudents): void
    {
        $this->freeStudents = $freeStudents;
    }

    /**
     * @return array
     */
    public function getBusyStudents(): array
    {
        return $this->busyStudents;
    }

    /**
     * @param array $busyStudents
     */
    public function setBusyStudents(array $busyStudents): void
    {
        $this->busyStudents = $busyStudents;
    }
    private array $busyStudents = [];

    public function getStudent(): Student
    {
        if (count($this->freeStudents) === 0)
        {
            $student = new Student();
        } else {
            $student = array_pop($this->freeStudents);
        }

        $this->busyStudents[spl_object_hash($student)] = $student;
        return $student;
    }

    public function release(Student $student)
    {
        $key = spl_object_hash($student);
        if (isset($this->busyStudents[$key])) {
            unset($this->busyStudents[$key]);
            $this->freeStudents[$key] = $student;
        }

    }
}

class Student
{
    public function work()
    {
        print_r('Im working');
    }
}

$pool = new StudentPool();
$student = $pool->getStudent();
$student2 = $pool->getStudent();
$student3 = $pool->getStudent();
$pool->release($student2);
//$student->work();
var_dump($pool->getFreeStudents());