<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse504Errors;

final class ListAccountIpsResponse504 extends DTO
{
    public ListAccountIpsResponse504Errors $errors;
}
