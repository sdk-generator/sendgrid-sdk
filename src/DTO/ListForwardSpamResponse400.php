<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse400Errors;

final class ListForwardSpamResponse400 extends DTO
{
    public ListForwardSpamResponse400Errors $errors;
}
