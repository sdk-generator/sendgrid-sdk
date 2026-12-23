<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EngagementUrlContentType;

final class EngagementUrlOffset extends DTO
{
    public int $index;

    public EngagementUrlContentType $type;
}
