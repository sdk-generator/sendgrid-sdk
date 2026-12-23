<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse404Errors;

final class GetAccountStateResponse404 extends DTO
{
    public GetAccountStateResponse404Errors $errors;
}
