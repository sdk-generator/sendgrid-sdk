<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SegmentRefreshRequest extends DTO
{
    #[Required]
    public string $user_time_zone;
}
