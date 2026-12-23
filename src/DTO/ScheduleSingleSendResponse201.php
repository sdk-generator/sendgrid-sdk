<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\McSinglesendsStatus;

final class ScheduleSingleSendResponse201 extends DTO
{
    public string $send_at;

    public McSinglesendsStatus $status;
}
