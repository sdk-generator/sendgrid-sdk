<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\Get\Response200\Result;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\SendIps\Pools\Get\Response200\Result\Item\Regions;

final class Item extends DTO
{
    public string $id;

    #[Length(max: 10)]
    public Strings $ips_preview;

    public string $name;

    public Regions $regions;

    public int $total_ip_count;
}
