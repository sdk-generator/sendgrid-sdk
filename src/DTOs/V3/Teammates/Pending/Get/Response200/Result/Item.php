<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Pending\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Item extends DTO
{
    public string $email;

    public int $expiration_date;

    public bool $is_admin;

    public Strings $scopes;

    public string $token;
}
