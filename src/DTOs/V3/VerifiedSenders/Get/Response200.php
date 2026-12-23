<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderResponse200Results;

final class Response200 extends DTO
{
    public ListVerifiedSenderResponse200Results $results;
}
