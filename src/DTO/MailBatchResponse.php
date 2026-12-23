<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MailBatchResponse extends DTO
{
    public string $batch_id;
}
