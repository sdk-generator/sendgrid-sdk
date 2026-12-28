<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TransactionalTemplateWarning extends DTO
{
    public string $message;
}
