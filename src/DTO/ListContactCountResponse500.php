<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactCountResponse500Errors;

final class ListContactCountResponse500 extends DTO
{
    public ListContactCountResponse500Errors $errors;
}
