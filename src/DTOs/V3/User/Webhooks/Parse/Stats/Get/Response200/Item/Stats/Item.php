<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Stats\Get\Response200\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Stats\Get\Response200\Item\Stats\Item\Metrics;

final class Item extends DTO
{
    public Metrics $metrics;
}
