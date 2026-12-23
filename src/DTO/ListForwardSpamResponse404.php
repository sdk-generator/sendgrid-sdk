<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse404Errors;

final class ListForwardSpamResponse404 extends DTO
{
    public ListForwardSpamResponse404Errors $errors;
}
