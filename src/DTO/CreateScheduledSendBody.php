<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\ScheduledSendsStatus;

final class CreateScheduledSendBody extends DTO
{
    #[Required, Pattern('^[a-zA-Z0-9]')]
    public string $batch_id;

    #[Required]
    public ScheduledSendsStatus $status;
}
