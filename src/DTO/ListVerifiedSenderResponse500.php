<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListVerifiedSenderResponse500Errors;

final class ListVerifiedSenderResponse500 extends DTO
{
    public ListVerifiedSenderResponse500Errors $errors;
}
