<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse500Errors;

final class ListForwardSpamResponse500 extends DTO
{
    public ListForwardSpamResponse500Errors $errors;
}
