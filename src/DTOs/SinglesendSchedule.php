<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\McSinglesendsStatus1;

final class SinglesendSchedule extends DTO
{
    #[Required]
    public string $send_at;

    public McSinglesendsStatus1 $status;
}
