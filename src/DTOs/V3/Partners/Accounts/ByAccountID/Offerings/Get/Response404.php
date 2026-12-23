<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse404Errors;

final class Response404 extends DTO
{
    public ListAccountOfferingResponse404Errors $errors;
}
