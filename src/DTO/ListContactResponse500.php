<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactResponse500Errors;

final class ListContactResponse500 extends DTO
{
    public ListContactResponse500Errors $errors;
}
