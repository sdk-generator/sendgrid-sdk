<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIpPoolIpsResponse404Errors;

final class UpdateIpPoolIpsResponse404 extends DTO
{
    public UpdateIpPoolIpsResponse404Errors $errors;
}
