<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse502Errors;

final class ListAccountResponse502 extends DTO
{
    public ListAccountResponse502Errors $errors;
}
