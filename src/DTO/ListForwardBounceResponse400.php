<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse400Errors;

final class ListForwardBounceResponse400 extends DTO
{
    public ListForwardBounceResponse400Errors $errors;
}
