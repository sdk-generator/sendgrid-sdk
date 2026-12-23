<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post\Response400\Errors;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $field;

    public string $message;
}
