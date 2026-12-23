<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse401Errors;

final class Response401 extends DTO
{
    public ListAccountOfferingResponse401Errors $errors;
}
