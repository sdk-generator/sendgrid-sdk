<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Dns\Email\Post\Response400;

use \SDKRuntime\Models\DTO;

final class Errors extends DTO
{
    public string $error;

    public string $field;
}
