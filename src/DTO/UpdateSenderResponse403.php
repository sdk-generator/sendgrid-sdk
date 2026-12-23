<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSenderResponse403Errors;

final class UpdateSenderResponse403 extends DTO
{
    public UpdateSenderResponse403Errors $errors;
}
