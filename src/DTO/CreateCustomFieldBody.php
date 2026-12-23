<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateCustomFieldBody extends DTO
{
    public string $name;

    public string $type;
}
