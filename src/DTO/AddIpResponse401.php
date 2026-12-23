<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpResponse401Errors;

final class AddIpResponse401 extends DTO
{
    public AddIpResponse401Errors $errors;
}
