<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse500Errors;

final class RemoveAccountIpsResponse500 extends DTO
{
    public RemoveAccountIpsResponse500Errors $errors;
}
