<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SubuserStats\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\SubuserStats\Stats\Item\Metrics;

final class Item extends DTO
{
    public string $first_name;

    public string $last_name;

    public Metrics $metrics;

    public string $name;

    public string $type;
}
