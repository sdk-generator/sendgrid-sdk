<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteContactIdentifierResponse500Errors;

final class DeleteContactIdentifierResponse500 extends DTO
{
    public DeleteContactIdentifierResponse500Errors $errors;
}
