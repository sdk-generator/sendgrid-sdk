<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse503Errors;

final class GetAccountStateResponse503 extends DTO
{
    public GetAccountStateResponse503Errors $errors;
}
