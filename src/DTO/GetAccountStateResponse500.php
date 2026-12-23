<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse500Errors;

final class GetAccountStateResponse500 extends DTO
{
    public GetAccountStateResponse500Errors $errors;
}
