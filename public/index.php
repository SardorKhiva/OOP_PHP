<?php

// quyidagi kod bir biri bilan bog'liq, classdan obyekt olish uchun
// use App\Odam; 
// $Sardor1 = new Odam;

// require_once ('../app/Odam.php');  // bu composersiz ishlaydi
require_once ('../vendor/autoload.php'); // bu composer bilan ishlaydi

$Sardor1 = new \App\Odam();
$Sardor2 = new App\Worker();

$Sardor1->ism();
$Sardor2->work();

