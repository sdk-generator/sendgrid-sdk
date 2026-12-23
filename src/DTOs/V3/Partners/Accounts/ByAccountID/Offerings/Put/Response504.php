<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse504Errors;

final class Response504 extends DTO
{
    public UpdateAccountOfferingResponse504Errors $errors;
}
