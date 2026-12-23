<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse401Errors;

final class ListForwardSpamResponse401 extends DTO
{
    public ListForwardSpamResponse401Errors $errors;
}
