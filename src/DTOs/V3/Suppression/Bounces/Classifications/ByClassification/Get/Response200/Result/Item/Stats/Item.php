<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\ByClassification\Get\Response200\Result\Item\Stats;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $count;

    public string $domain;
}
