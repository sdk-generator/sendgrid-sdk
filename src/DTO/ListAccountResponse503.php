<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse503Errors;

final class ListAccountResponse503 extends DTO
{
    public ListAccountResponse503Errors $errors;
}
