<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\WarmUpIpResponse404Errors;

final class WarmUpIpResponse404 extends DTO
{
    public WarmUpIpResponse404Errors $errors;
}
