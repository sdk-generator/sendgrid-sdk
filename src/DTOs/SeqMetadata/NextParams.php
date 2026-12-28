<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SeqMetadata;

use \SDKRuntime\Models\DTO;

final class NextParams extends DTO
{
    public string $after_key;
}
