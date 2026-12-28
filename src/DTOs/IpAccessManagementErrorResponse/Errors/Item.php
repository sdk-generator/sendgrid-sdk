<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IpAccessManagementErrorResponse\Errors;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ?string $field;

    public stdClass $help;

    public string $message;
}
