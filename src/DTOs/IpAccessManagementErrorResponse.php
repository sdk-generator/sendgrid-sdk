<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpAccessManagementErrorResponseErrors;

final class IpAccessManagementErrorResponse extends DTO
{
    public IpAccessManagementErrorResponseErrors $errors;

    public string $id;
}
