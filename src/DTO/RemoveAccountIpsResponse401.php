<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse401Errors;

final class RemoveAccountIpsResponse401 extends DTO
{
    public RemoveAccountIpsResponse401Errors $errors;
}
