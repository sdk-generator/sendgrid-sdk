<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse502Errors;

final class ListAccountIpsResponse502 extends DTO
{
    public ListAccountIpsResponse502Errors $errors;
}
