<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSenderResponse200Result;

final class Response200 extends DTO
{
    public ListSenderResponse200Result $result;
}
