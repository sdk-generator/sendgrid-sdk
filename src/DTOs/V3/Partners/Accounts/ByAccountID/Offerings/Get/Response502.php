<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse502Errors;

final class Response502 extends DTO
{
    public ListAccountOfferingResponse502Errors $errors;
}
