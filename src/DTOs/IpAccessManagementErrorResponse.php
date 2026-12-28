<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpAccessManagementErrorResponse\Errors;

final class IpAccessManagementErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
