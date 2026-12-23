<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MailBatchId extends DTO
{
    #[Required, Pattern('^[a-zA-Z0-9\\-\\_]')]
    public string $batch_id;
}
