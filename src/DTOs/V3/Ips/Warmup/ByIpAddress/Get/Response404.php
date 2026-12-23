<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Warmup\ByIpAddress\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetWarmUpIpResponse404Errors;

final class Response404 extends DTO
{
    public GetWarmUpIpResponse404Errors $errors;
}
