<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\ScheduledSendsStatus2;

final class ScheduledSendStatus extends DTO
{
    #[Required, Pattern('^[a-zA-Z0-9\\-\\_]')]
    public string $batch_id;

    #[Required]
    public ScheduledSendsStatus2 $status;
}
