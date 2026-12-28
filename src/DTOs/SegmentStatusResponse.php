<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SegmentStatusResponse extends DTO
{
    public string $error_message;

    #[Required]
    public string $query_validation;
}
