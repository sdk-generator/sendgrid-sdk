<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderDomainResponse500Errors;

final class ListVerifiedSenderDomainResponse500 extends DTO
{
    public ListVerifiedSenderDomainResponse500Errors $errors;
}
