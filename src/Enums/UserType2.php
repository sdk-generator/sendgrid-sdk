<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum UserType2: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case Teammate = 'teammate';
}
