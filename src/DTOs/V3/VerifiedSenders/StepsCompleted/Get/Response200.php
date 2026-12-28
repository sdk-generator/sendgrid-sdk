<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\StepsCompleted\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\VerifiedSenders\StepsCompleted\Get\Response200\Results;

final class Response200 extends DTO
{
    public Results $results;
}
