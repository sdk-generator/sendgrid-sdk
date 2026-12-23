<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpAddressManagementErrorResponseErrors;

final class IpAddressManagementErrorResponse extends DTO
{
    public IpAddressManagementErrorResponseErrors $errors;
}
