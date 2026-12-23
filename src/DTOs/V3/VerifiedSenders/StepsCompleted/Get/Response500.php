<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\StepsCompleted\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderStepsCompletedResponse500Errors;

final class Response500 extends DTO
{
    public ListVerifiedSenderStepsCompletedResponse500Errors $errors;
}
