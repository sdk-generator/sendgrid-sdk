<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse502Errors;

final class GetAccountStateResponse502 extends DTO
{
    public GetAccountStateResponse502Errors $errors;
}
