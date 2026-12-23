<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactResponse400Errors;

final class ListContactResponse400 extends DTO
{
    public ListContactResponse400Errors $errors;
}
