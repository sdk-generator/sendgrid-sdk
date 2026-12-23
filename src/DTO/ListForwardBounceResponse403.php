<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse403Errors;

final class ListForwardBounceResponse403 extends DTO
{
    public ListForwardBounceResponse403Errors $errors;
}
