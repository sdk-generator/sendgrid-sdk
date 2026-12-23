<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse504Errors;

final class ListAccountResponse504 extends DTO
{
    public ListAccountResponse504Errors $errors;
}
