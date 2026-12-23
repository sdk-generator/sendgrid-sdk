<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\StopIpWarmUpResponse404Errors;

final class StopIpWarmUpResponse404 extends DTO
{
    public StopIpWarmUpResponse404Errors $errors;
}
