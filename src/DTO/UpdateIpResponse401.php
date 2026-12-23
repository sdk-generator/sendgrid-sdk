<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIpResponse401Errors;

final class UpdateIpResponse401 extends DTO
{
    public UpdateIpResponse401Errors $errors;
}
