<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListScheduledSendResponse500ErrorsItem extends DTO
{
    public string $message;
}
