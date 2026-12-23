<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListReservedFieldResponse200ReservedFields;

final class ListReservedFieldResponse200 extends DTO
{
    public ListReservedFieldResponse200ReservedFields $reserved_fields;
}
