<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse401Errors;

final class ListIpAssignedToIpPoolResponse401 extends DTO
{
    public ListIpAssignedToIpPoolResponse401Errors $errors;
}
