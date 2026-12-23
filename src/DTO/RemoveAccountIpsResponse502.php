<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse502Errors;

final class RemoveAccountIpsResponse502 extends DTO
{
    public RemoveAccountIpsResponse502Errors $errors;
}
