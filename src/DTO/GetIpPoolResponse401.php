<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIpPoolResponse401Errors;

final class GetIpPoolResponse401 extends DTO
{
    public GetIpPoolResponse401Errors $errors;
}
