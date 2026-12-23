<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\IpAddressManagementRegion2;

final class Response201 extends DTO
{
    public string $ip;

    public bool $is_auto_warmup;

    public bool $is_parent_assigned;

    public IpAddressManagementRegion2 $region;

    public Strings $subusers;
}
