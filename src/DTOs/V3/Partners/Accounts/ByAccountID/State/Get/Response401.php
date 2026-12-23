<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse401Errors;

final class Response401 extends DTO
{
    public GetAccountStateResponse401Errors $errors;
}
