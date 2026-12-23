<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse503Errors;

final class AddAccountIpsResponse503 extends DTO
{
    public AddAccountIpsResponse503Errors $errors;
}
