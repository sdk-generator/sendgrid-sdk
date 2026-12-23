<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse500Errors;

final class Response500 extends DTO
{
    public ListAccountOfferingResponse500Errors $errors;
}
