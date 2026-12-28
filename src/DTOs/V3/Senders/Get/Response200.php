<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SenderIdArray;

final class Response200 extends DTO
{
    public SenderIdArray $result;
}
