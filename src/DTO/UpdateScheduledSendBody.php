<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\ScheduledSendsStatus;

final class UpdateScheduledSendBody extends DTO
{
    #[Required]
    public ScheduledSendsStatus $status;
}
