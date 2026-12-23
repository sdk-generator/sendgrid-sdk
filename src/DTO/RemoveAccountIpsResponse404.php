<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\RemoveAccountIpsResponse404Errors;

final class RemoveAccountIpsResponse404 extends DTO
{
    public RemoveAccountIpsResponse404Errors $errors;
}
