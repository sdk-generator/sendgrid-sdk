<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteContactResponse500Errors;

final class DeleteContactResponse500 extends DTO
{
    public DeleteContactResponse500Errors $errors;
}
