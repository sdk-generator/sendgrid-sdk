<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\ScheduledSendsStatus1;

final class UpdateScheduledSendBody extends DTO
{
    #[Required]
    public ScheduledSendsStatus1 $status;
}
