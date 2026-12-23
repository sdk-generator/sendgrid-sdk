<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountIpsResponse404Errors;

final class ListAccountIpsResponse404 extends DTO
{
    public ListAccountIpsResponse404Errors $errors;
}
