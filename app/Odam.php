<?php

namespace App;

class Odam
{
    public array $f_i_sh;
    public array $manzil;
    public int $yil;
    public int $yosh;

    public function __construct($f_i_sh, $manzil, $yil, $yosh)
    {
        $this->f_i_sh = $f_i_sh;
        $this->manzil = $manzil;
        $this->yil = $yil;
        $this->yosh = $yosh;
    }

    public function ism()
    {
        print_r("Bu odam classi");
    }

}