<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Status\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Contactdb\Status\Get\Response200\Status;

final class Response200 extends DTO
{
    public Status $status;
}
