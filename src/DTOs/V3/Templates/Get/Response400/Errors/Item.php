<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Templates\Get\Response400\Errors;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $error_id;

    public string $message;
}
