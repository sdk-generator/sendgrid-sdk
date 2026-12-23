<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse403Errors;

final class Response403 extends DTO
{
    public GetAccountStateResponse403Errors $errors;
}
