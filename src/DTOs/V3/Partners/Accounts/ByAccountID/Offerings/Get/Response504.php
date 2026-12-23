<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse504Errors;

final class Response504 extends DTO
{
    public ListAccountOfferingResponse504Errors $errors;
}
