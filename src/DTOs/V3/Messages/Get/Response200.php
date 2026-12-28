<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Messages\Get\Response200\Messages;

final class Response200 extends DTO
{
    public Messages $messages;
}
