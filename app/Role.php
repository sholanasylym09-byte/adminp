<?php

namespace App;

enum Role: string
{
    case User = 'user';
    case Moderator = 'moderator';

    public function label()
    {
        return $this === self::User ? 'Пользователь' : 'Модератор';
    }
}
