<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSingleSendResponse404Errors;

final class DeleteSingleSendResponse404 extends DTO
{
    public DeleteSingleSendResponse404Errors $errors;
}
