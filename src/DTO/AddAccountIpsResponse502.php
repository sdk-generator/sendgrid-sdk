<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse502Errors;

final class AddAccountIpsResponse502 extends DTO
{
    public AddAccountIpsResponse502Errors $errors;
}
