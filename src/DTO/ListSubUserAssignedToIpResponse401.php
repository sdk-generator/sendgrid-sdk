<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubUserAssignedToIpResponse401Errors;

final class ListSubUserAssignedToIpResponse401 extends DTO
{
    public ListSubUserAssignedToIpResponse401Errors $errors;
}
