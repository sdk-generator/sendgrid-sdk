<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse403Errors;

final class Response403 extends DTO
{
    public ListAccountOfferingResponse403Errors $errors;
}
