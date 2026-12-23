<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSubUsersFromIpResponse401Errors;

final class DeleteSubUsersFromIpResponse401 extends DTO
{
    public DeleteSubUsersFromIpResponse401Errors $errors;
}
