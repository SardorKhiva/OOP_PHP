<?php

// quyidagi kod bir biri bilan bog'liq, classdan obyekt olish uchun
// use App\Odam; 
// $Sardor1 = new Odam;

// require_once ('../app/Odam.php');  // bu composersiz ishlaydi
require_once ('../vendor/autoload.php'); // bu composer bilan ishlaydi

// constructor orqali obyekt yaratish va qiymatlar berish
$Sardor1 = new \App\Odam(["Sardor", "Uzb"], ["Toshkent", "Chilonzor"], 1999, 25); 
$Sardor2 = new App\Worker();  // constructor bo'lmasa ham obyekt olish mumkin

$Sardor1->ism();
$Sardor2->work();

var_dump($Sardor1);
var_dump($Sardor2);


