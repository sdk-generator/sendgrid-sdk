<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse504Errors;

final class GetAccountStateResponse504 extends DTO
{
    public GetAccountStateResponse504Errors $errors;
}
