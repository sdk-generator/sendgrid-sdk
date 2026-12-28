<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Senders\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\SenderArray;

final class Response200 extends DTO
{
    public SenderArray $results;
}
