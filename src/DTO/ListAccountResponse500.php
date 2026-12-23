<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse500Errors;

final class ListAccountResponse500 extends DTO
{
    public ListAccountResponse500Errors $errors;
}
