<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSenderResponse404Errors;

final class DeleteSenderResponse404 extends DTO
{
    public DeleteSenderResponse404Errors $errors;
}
