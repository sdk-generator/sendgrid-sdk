<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse404Errors;

final class Response404 extends DTO
{
    public GetAccountStateResponse404Errors $errors;
}
