<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IpProvisioningErrorResponseArray;

final class Response400 extends DTO
{
    public IpProvisioningErrorResponseArray $errors;
}
