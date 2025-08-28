<?php
namespace App;

class Worker
{
    public string $name;
    public int $age;
    public int $salary;
    public int $hours;

    public function work()
    {
        print_r("i am working class");
    }
}