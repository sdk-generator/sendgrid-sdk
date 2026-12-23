<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\McSinglesendsItems;

final class SinglesendSchedule extends DTO
{
    #[Required]
    public string $send_at;

    public McSinglesendsItems $status;
}
