<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse403Errors;

final class ListForwardSpamResponse403 extends DTO
{
    public ListForwardSpamResponse403Errors $errors;
}
