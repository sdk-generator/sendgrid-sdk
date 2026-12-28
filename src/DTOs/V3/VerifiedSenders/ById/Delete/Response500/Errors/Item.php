<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\ById\Delete\Response500\Errors;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $message;
}
