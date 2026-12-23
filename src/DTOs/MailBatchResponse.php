<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MailBatchResponse extends DTO
{
    public string $batch_id;
}
