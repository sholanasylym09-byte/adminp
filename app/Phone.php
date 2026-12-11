<?php

namespace App;

class Phone
{
    public static function normalize(string $value): ?string
    {
        if (! preg_match('/^\+?[0-9() -]+$/D', $value)) {
            return null;
        }
        $d = preg_replace('/\D/', '', $value);

        return preg_match('/^(?:7|8)?(\d{10})$/D', $d, $m) ? '7'.$m[1] : null;
    }
}
