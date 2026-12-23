<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse500Errors;

final class AddAccountIpsResponse500 extends DTO
{
    public AddAccountIpsResponse500Errors $errors;
}
