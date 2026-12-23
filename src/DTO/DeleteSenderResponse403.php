<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSenderResponse403Errors;

final class DeleteSenderResponse403 extends DTO
{
    public DeleteSenderResponse403Errors $errors;
}
