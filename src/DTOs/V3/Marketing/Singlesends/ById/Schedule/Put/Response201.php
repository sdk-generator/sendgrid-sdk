<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Singlesends\ById\Schedule\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\McSinglesendsStatus;

final class Response201 extends DTO
{
    public string $send_at;

    public McSinglesendsStatus $status;
}
