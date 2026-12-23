<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AddSubUsersToIpResponse200 extends DTO
{
    public string $ip;

    public Strings $subusers;
}
