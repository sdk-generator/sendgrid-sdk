<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse503Errors;

final class Response503 extends DTO
{
    public ListAccountOfferingResponse503Errors $errors;
}
