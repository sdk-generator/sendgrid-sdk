<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSingleSendResponse404Errors;

final class UpdateSingleSendResponse404 extends DTO
{
    public UpdateSingleSendResponse404Errors $errors;
}
