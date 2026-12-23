<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse500Errors;

final class ListAccountIpsResponse500 extends DTO
{
    public ListAccountIpsResponse500Errors $errors;
}
