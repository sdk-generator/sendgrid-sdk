<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse403Errors;

final class ListAccountResponse403 extends DTO
{
    public ListAccountResponse403Errors $errors;
}
