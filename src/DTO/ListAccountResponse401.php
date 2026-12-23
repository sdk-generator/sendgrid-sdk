<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse401Errors;

final class ListAccountResponse401 extends DTO
{
    public ListAccountResponse401Errors $errors;
}
