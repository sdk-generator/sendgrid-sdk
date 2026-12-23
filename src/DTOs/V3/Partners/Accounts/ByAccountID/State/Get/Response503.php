<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse503Errors;

final class Response503 extends DTO
{
    public GetAccountStateResponse503Errors $errors;
}
