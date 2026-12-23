<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class IpAccessManagementErrorResponseErrorsItem extends DTO
{
    public ?string $field;

    public stdClass $help;

    public string $message;
}
