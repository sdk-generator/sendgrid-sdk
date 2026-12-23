<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse403Errors;

final class GetAccountStateResponse403 extends DTO
{
    public GetAccountStateResponse403Errors $errors;
}
