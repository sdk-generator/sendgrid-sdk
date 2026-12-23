<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class ListContactCountResponse200BillableBreakdown extends DTO
{
    public stdClass $breakdown;

    public int $total;
}
