<?php
namespace App;

abstract class Worker implements WorkerInterface
{
    private string $name;
    private int $age;
    private int $experience;
    private int $position;

    public function work()
    {
        print_r("i am working class");
    }
    
}