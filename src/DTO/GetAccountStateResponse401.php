<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse401Errors;

final class GetAccountStateResponse401 extends DTO
{
    public GetAccountStateResponse401Errors $errors;
}
