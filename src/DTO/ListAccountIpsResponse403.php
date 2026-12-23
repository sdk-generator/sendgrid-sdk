<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse403Errors;

final class ListAccountIpsResponse403 extends DTO
{
    public ListAccountIpsResponse403Errors $errors;
}
