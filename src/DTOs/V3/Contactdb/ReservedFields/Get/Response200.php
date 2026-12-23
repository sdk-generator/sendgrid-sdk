<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\ReservedFields\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListReservedFieldResponse200ReservedFields;

final class Response200 extends DTO
{
    public ListReservedFieldResponse200ReservedFields $reserved_fields;
}
