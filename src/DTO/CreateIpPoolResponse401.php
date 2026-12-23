<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateIpPoolResponse401Errors;

final class CreateIpPoolResponse401 extends DTO
{
    public CreateIpPoolResponse401Errors $errors;
}
