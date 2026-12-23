<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse502Errors;

final class Response502 extends DTO
{
    public UpdateAccountOfferingResponse502Errors $errors;
}
