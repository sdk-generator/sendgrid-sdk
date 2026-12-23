<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse503Errors;

final class Response503 extends DTO
{
    public UpdateAccountOfferingResponse503Errors $errors;
}
