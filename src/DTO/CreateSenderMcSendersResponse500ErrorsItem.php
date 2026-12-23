<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateSenderMcSendersResponse500ErrorsItem extends DTO
{
    public string $message;
}
