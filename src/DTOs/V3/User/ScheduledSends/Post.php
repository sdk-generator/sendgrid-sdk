<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\ScheduledSends;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\ScheduledSendsStatus;

final class Post extends DTO
{
    #[Required, Pattern('^[a-zA-Z0-9]')]
    public string $batch_id;

    #[Required]
    public ScheduledSendsStatus $status;
}
