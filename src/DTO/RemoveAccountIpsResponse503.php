<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse503Errors;

final class RemoveAccountIpsResponse503 extends DTO
{
    public RemoveAccountIpsResponse503Errors $errors;
}
