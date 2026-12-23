<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse504Errors;

final class AddAccountIpsResponse504 extends DTO
{
    public AddAccountIpsResponse504Errors $errors;
}
