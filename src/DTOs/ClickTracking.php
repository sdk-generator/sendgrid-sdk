<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ClickTracking extends DTO
{
    #[Required]
    public bool $enable_text;

    #[Required]
    public bool $enabled;
}
