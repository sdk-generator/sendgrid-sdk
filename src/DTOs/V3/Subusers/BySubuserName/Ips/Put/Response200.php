<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Subusers\BySubuserName\Ips\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    public Strings $ips;
}
