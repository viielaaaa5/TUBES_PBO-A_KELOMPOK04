<?php

namespace App\Exceptions\Custom;

use Exception;

class MenuTidakTersediaException extends Exception
{
    public function __construct(
        public string $namaMenu
    ) {
        parent::__construct(
            "Menu {$namaMenu} sedang tidak tersedia."
        );
    }
}