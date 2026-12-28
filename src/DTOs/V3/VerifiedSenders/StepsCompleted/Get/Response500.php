<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\StepsCompleted\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\VerifiedSenders\StepsCompleted\Get\Response500\Errors;

final class Response500 extends DTO
{
    public Errors $errors;
}
