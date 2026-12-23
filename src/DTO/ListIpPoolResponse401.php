<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpPoolResponse401Errors;

final class ListIpPoolResponse401 extends DTO
{
    public ListIpPoolResponse401Errors $errors;
}
