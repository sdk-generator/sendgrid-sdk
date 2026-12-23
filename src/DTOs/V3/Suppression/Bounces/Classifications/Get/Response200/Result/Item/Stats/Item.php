<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\Get\Response200\Result\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Classification;

final class Item extends DTO
{
    public Classification $classification;

    public int $count;
}
