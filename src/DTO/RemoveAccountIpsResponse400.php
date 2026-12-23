<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse400Errors;

final class RemoveAccountIpsResponse400 extends DTO
{
    public RemoveAccountIpsResponse400Errors $errors;
}
