<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum UserType1: string
{
    case Admin = 'admin';
    case Owner = 'owner';
    case Teammate = 'teammate';
}
