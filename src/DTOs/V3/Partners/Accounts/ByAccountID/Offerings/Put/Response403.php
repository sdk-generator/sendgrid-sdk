<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse403Errors;

final class Response403 extends DTO
{
    public UpdateAccountOfferingResponse403Errors $errors;
}
