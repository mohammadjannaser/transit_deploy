<?php

namespace App\Enum;


class ComboType 
{

    const SINGLE = 'single';
    const COMBO_MAIN = 'combo_main';
    const COMBO_SUB = 'combo_sub';

    public static function getValues()
    {
        return [
            self::SINGLE,
            self::COMBO_MAIN,
            self::COMBO_SUB
        ];
    }
}