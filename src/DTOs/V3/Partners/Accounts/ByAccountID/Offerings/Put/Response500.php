<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse500Errors;

final class Response500 extends DTO
{
    public UpdateAccountOfferingResponse500Errors $errors;
}
