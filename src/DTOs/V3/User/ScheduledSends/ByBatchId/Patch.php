<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends\ByBatchId;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\ScheduledSendsStatus1;

final class Patch extends DTO
{
    #[Required]
    public ScheduledSendsStatus1 $status;
}
