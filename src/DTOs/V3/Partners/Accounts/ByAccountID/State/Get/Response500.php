<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse500Errors;

final class Response500 extends DTO
{
    public GetAccountStateResponse500Errors $errors;
}
