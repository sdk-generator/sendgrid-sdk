<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddSubUsersToIpResponse401Errors;

final class AddSubUsersToIpResponse401 extends DTO
{
    public AddSubUsersToIpResponse401Errors $errors;
}
