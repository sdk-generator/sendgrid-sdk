<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse404Errors;

final class Response404 extends DTO
{
    public ListAccountResponse404Errors $errors;
}
