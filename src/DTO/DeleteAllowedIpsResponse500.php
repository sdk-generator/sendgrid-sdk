<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAllowedIpsResponse500Errors;

final class DeleteAllowedIpsResponse500 extends DTO
{
    public DeleteAllowedIpsResponse500Errors $errors;
}
