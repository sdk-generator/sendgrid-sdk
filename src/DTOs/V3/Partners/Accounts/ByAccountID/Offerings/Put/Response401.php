<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse401Errors;

final class Response401 extends DTO
{
    public UpdateAccountOfferingResponse401Errors $errors;
}
