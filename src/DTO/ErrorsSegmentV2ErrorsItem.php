<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ErrorsSegmentV2ErrorsItem extends DTO
{
    #[Required]
    public string $field;

    #[Required]
    public string $message;
}
