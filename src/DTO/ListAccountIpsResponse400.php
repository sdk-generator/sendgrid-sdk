<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse400Errors;

final class ListAccountIpsResponse400 extends DTO
{
    public ListAccountIpsResponse400Errors $errors;
}
