<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AddIpsToIpPoolResponse200 extends DTO
{
    public string $id;

    public Strings $ips;

    public string $name;
}
