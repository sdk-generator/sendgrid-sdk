<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIpPoolResponse401Errors;

final class UpdateIpPoolResponse401 extends DTO
{
    public UpdateIpPoolResponse401Errors $errors;
}
