<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse404Errors;

final class AddAccountIpsResponse404 extends DTO
{
    public AddAccountIpsResponse404Errors $errors;
}
