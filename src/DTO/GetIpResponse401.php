<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIpResponse401Errors;

final class GetIpResponse401 extends DTO
{
    public GetIpResponse401Errors $errors;
}
