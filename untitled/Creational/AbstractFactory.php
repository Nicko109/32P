<?php
//Используется для того чтобы 1 класс создавал другой и при этом много разновидностей классификации классов и их подклассов
interface AbstractFactory
{
    public static function makeDeveloperStudent(): DeveloperStudent;
    public static function makeDesignerStudent(): DesignerStudent;
}

class OutSourceStudentFactory implements AbstractFactory
{

    public static function makeDeveloperStudent(): DeveloperStudent
    {
        return new OutsourceDeveloperStudent();
    }

    public static function makeDesignerStudent(): DesignerStudent
    {
        return new OutsourceDesignerStudent();
    }
}

class NativeStudentFactory implements AbstractFactory
{

    public static function makeDeveloperStudent(): DeveloperStudent
    {
        return new NativeDeveloperStudent();
    }

    public static function makeDesignerStudent(): DesignerStudent
    {
        return new NativeDesignerStudent();
    }
}


interface Student
{
    public function work();
}

interface DeveloperStudent extends Student
{
}

interface DesignerStudent extends Student
{
}

class NativeDeveloperStudent implements DeveloperStudent
{

    public function work()
    {
        print_r('Im native developing');
    }
}

class OutsourceDeveloperStudent implements DeveloperStudent
{

    public function work()
    {
        print_r('Im outsource developing');
    }
}

class NativeDesignerStudent implements DesignerStudent
{

    public function work()
    {
        print_r('Im native designing');
    }
}

class OutsourceDesignerStudent implements DesignerStudent
{

    public function work()
    {
        print_r('Im outsource designing');
    }
}

$nativeDeveloper = NativeStudentFactory::makeDeveloperStudent();
$nativeDesigner = NativeStudentFactory::makeDesignerStudent();
$OutsourceDeveloper = OutsourceStudentFactory::makeDeveloperStudent();
$OutsourceDesigner = OutsourceStudentFactory::makeDesignerStudent();

$nativeDeveloper->work();
$nativeDesigner->work();
$OutsourceDeveloper->work();
$OutsourceDesigner->work();