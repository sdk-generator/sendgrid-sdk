<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse401Errors;

final class ListForwardBounceResponse401 extends DTO
{
    public ListForwardBounceResponse401Errors $errors;
}
