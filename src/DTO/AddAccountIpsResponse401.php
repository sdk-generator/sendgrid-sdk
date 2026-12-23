<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse401Errors;

final class AddAccountIpsResponse401 extends DTO
{
    public AddAccountIpsResponse401Errors $errors;
}
