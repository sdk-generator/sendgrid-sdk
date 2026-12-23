<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\ErrorsSegmentV2\Errors;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $message;
}
