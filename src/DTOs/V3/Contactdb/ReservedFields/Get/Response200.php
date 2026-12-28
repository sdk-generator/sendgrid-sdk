<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\ReservedFields\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Contactdb\ReservedFields\Get\Response200\ReservedFields;

final class Response200 extends DTO
{
    public ReservedFields $reserved_fields;
}
