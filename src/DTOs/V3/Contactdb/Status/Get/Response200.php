<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Status\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListStatusResponse200Status;

final class Response200 extends DTO
{
    public ListStatusResponse200Status $status;
}
