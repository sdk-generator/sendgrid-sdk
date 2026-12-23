<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse401Errors;

final class ListAccountIpsResponse401 extends DTO
{
    public ListAccountIpsResponse401Errors $errors;
}
