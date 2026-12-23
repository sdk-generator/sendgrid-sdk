<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SenderIdRequestReplyTo extends DTO
{
    public string $email;

    public string $name;
}
