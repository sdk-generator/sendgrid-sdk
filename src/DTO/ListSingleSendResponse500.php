<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSingleSendResponse500Errors;

final class ListSingleSendResponse500 extends DTO
{
    public ListSingleSendResponse500Errors $errors;
}
