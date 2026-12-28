<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifiedSenderResponseArray;

final class Response200 extends DTO
{
    public VerifiedSenderResponseArray $results;
}
