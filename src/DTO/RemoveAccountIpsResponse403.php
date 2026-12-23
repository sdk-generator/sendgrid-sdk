<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse403Errors;

final class RemoveAccountIpsResponse403 extends DTO
{
    public RemoveAccountIpsResponse403Errors $errors;
}
