<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateSenderResponse404Errors;

final class UpdateSenderResponse404 extends DTO
{
    public UpdateSenderResponse404Errors $errors;
}
