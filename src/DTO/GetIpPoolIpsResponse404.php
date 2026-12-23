<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIpPoolIpsResponse404Errors;

final class GetIpPoolIpsResponse404 extends DTO
{
    public GetIpPoolIpsResponse404Errors $errors;
}
