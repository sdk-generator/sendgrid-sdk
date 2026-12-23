<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse400Errors;

final class GetAccountStateResponse400 extends DTO
{
    #[Required]
    public GetAccountStateResponse400Errors $errors;
}
