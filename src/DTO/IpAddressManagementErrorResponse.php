<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpAddressManagementErrorResponseErrors;

final class IpAddressManagementErrorResponse extends DTO
{
    public IpAddressManagementErrorResponseErrors $errors;
}
