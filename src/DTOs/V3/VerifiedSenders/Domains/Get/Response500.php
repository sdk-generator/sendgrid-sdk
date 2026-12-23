<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Domains\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderDomainResponse500Errors;

final class Response500 extends DTO
{
    public ListVerifiedSenderDomainResponse500Errors $errors;
}
