<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Count\Get\Response200;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class BillableBreakdown extends DTO
{
    #[Length(min: 0)]
    public stdClass $breakdown;

    public int $total;
}
