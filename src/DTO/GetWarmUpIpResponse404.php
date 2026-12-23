<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetWarmUpIpResponse404Errors;

final class GetWarmUpIpResponse404 extends DTO
{
    public GetWarmUpIpResponse404Errors $errors;
}
