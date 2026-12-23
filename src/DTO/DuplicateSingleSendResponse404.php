<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DuplicateSingleSendResponse404Errors;

final class DuplicateSingleSendResponse404 extends DTO
{
    public DuplicateSingleSendResponse404Errors $errors;
}
