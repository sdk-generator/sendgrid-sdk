<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse404Errors;

final class ListAccountResponse404 extends DTO
{
    public ListAccountResponse404Errors $errors;
}
