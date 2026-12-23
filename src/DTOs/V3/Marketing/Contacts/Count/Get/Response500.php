<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Contacts\Count\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListContactCountResponse500Errors;

final class Response500 extends DTO
{
    public ListContactCountResponse500Errors $errors;
}
