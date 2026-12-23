<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpResponse401Errors;

final class ListIpResponse401 extends DTO
{
    public ListIpResponse401Errors $errors;
}
