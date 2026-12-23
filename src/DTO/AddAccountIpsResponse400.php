<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddAccountIpsResponse400Errors;

final class AddAccountIpsResponse400 extends DTO
{
    public AddAccountIpsResponse400Errors $errors;
}
