<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse403Errors;

final class AddAccountIpsResponse403 extends DTO
{
    public AddAccountIpsResponse403Errors $errors;
}
