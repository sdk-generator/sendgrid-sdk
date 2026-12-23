<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse500Errors;

final class ListForwardBounceResponse500 extends DTO
{
    public ListForwardBounceResponse500Errors $errors;
}
