<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse504Errors;

final class RemoveAccountIpsResponse504 extends DTO
{
    public RemoveAccountIpsResponse504Errors $errors;
}
