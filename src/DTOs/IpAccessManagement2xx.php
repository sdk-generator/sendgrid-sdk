<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpAccessManagement2xxResult;

final class IpAccessManagement2xx extends DTO
{
    public IpAccessManagement2xxResult $result;
}
