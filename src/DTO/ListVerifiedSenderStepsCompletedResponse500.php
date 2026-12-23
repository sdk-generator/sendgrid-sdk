<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderStepsCompletedResponse500Errors;

final class ListVerifiedSenderStepsCompletedResponse500 extends DTO
{
    public ListVerifiedSenderStepsCompletedResponse500Errors $errors;
}
