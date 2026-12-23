<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse404Errors;

final class ListForwardBounceResponse404 extends DTO
{
    public ListForwardBounceResponse404Errors $errors;
}
